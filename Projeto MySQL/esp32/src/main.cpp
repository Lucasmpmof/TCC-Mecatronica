#include <Arduino.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>
#include <HTTPClient.h>
#include <WiFi.h>
#include <WiFiClientSecure.h>

// Fluxo principal do TCC:
// Laravel salva no MySQL -> publica na fila do Firebase -> ESP32 le Firebase -> ESP32 atualiza status no Firebase.
const bool USAR_FIREBASE = true;

const char *WIFI_SSID = "Wokwi-GUEST";
const char *WIFI_PASSWORD = "";

const char *FIREBASE_DATABASE_URL = "https://tcc-teste2-ddf7b-default-rtdb.firebaseio.com";

// Para teste, deixe vazio se as regras do Firebase permitirem leitura/escrita em /fila.
// Em producao, nao deixe secrets sensiveis gravados diretamente no firmware.
const char *FIREBASE_AUTH = "";

const char *DISPOSITIVO_ID = "esp32-01";

const int SERVO_1_PIN = 13;
const int SERVO_2_PIN = 12;
const int SERVO_3_PIN = 14;

const int ANGULO_REPOUSO = 0;
const int ANGULO_ACIONADO = 90;
const unsigned long INTERVALO_BUSCA_MS = 3000;

Servo servo1;
Servo servo2;
Servo servo3;
WiFiClientSecure secureClient;

unsigned long ultimaBusca = 0;
int indicePedidoSimulado = 0;

struct Pedido {
  String firebaseKey;
  int id;
  int servo;
  int quantidade;
};

Pedido pedidosSimulados[] = {
  {"simulado-1", 1, 1, 1},
  {"simulado-2", 2, 2, 2},
  {"simulado-3", 3, 3, 1},
  {"simulado-4", 4, 1, 3},
};

const int TOTAL_PEDIDOS_SIMULADOS = sizeof(pedidosSimulados) / sizeof(pedidosSimulados[0]);

String firebaseUrl(const String &path) {
  String url = String(FIREBASE_DATABASE_URL) + path;

  if (strlen(FIREBASE_AUTH) > 0) {
    url += "?auth=";
    url += FIREBASE_AUTH;
  }

  return url;
}

void httpBegin(HTTPClient &http, const String &url) {
  if (url.startsWith("https://")) {
    secureClient.setInsecure();
    http.begin(secureClient, url);
    return;
  }

  http.begin(url);
}

void conectarWiFi() {
  if (!USAR_FIREBASE) {
    return;
  }

  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  Serial.print("Conectando ao WiFi");

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println();
  Serial.print("WiFi conectado. IP: ");
  Serial.println(WiFi.localIP());
}

Servo *selecionarServo(int numeroServo) {
  if (numeroServo == 1) {
    return &servo1;
  }

  if (numeroServo == 2) {
    return &servo2;
  }

  if (numeroServo == 3) {
    return &servo3;
  }

  return nullptr;
}

bool acionarServo(int numeroServo, int quantidade) {
  Servo *servo = selecionarServo(numeroServo);

  if (servo == nullptr) {
    Serial.print("Servo invalido: ");
    Serial.println(numeroServo);
    return false;
  }

  Serial.print("Acionando servo ");
  Serial.print(numeroServo);
  Serial.print(" por ");
  Serial.print(quantidade);
  Serial.println(" vez(es)");

  for (int i = 0; i < quantidade; i++) {
    servo->write(ANGULO_ACIONADO);
    delay(700);
    servo->write(ANGULO_REPOUSO);
    delay(700);
  }

  return true;
}

bool buscarPedidoSimulado(Pedido &pedido) {
  if (indicePedidoSimulado >= TOTAL_PEDIDOS_SIMULADOS) {
    return false;
  }

  pedido = pedidosSimulados[indicePedidoSimulado];
  indicePedidoSimulado++;
  return true;
}

bool statusDisponivel(const char *status) {
  return strcmp(status, "aguardando") == 0 || strcmp(status, "novo") == 0 || strcmp(status, "enviado_firebase") == 0;
}

bool buscarPedidoFirebase(Pedido &pedido) {
  HTTPClient http;
  String url = firebaseUrl("/fila.json");

  httpBegin(http, url);
  int statusCode = http.GET();

  Serial.print("GET Firebase /fila -> ");
  Serial.println(statusCode);
  Serial.print("Voce é incrivel, parabéns! ");

  if (statusCode != 200) {
    Serial.println(http.getString());
    http.end();
    return false;
  }

  String resposta = http.getString();
  http.end();

  JsonDocument doc;
  DeserializationError error = deserializeJson(doc, resposta);

  if (error || !doc.is<JsonObject>()) {
    Serial.println("Fila vazia ou JSON invalido.");
    return false;
  }

  unsigned long menorTimestamp = 4294967295UL;
  bool encontrou = false;

  for (JsonPair item : doc.as<JsonObject>()) {
    JsonObject dados = item.value().as<JsonObject>();
    const char *status = dados["status"] | "";

    if (!statusDisponivel(status)) {
      continue;
    }

    unsigned long timestamp = dados["timestamp"] | 0;

    if (!encontrou || timestamp < menorTimestamp) {
      encontrou = true;
      menorTimestamp = timestamp;
      pedido.firebaseKey = item.key().c_str();
      pedido.id = dados["pedido_id"] | 0;
      pedido.servo = dados["servo"] | 0;
      pedido.quantidade = dados["quantidade"] | 1;
    }
  }

  return encontrou;
}

void atualizarStatusFirebase(const Pedido &pedido, const char *status, const char *erroMsg = nullptr) {
  if (!USAR_FIREBASE || pedido.firebaseKey.length() == 0) {
    return;
  }

  HTTPClient http;
  String url = firebaseUrl("/fila/" + pedido.firebaseKey + ".json");

  JsonDocument body;
  body["status"] = status;
  body["dispositivo_id"] = DISPOSITIVO_ID;
  body["atualizado_em"] = millis();

  if (erroMsg != nullptr) {
    body["erro_msg"] = erroMsg;
  }

  String json;
  serializeJson(body, json);

  httpBegin(http, url);
  http.addHeader("Content-Type", "application/json");
  int statusCode = http.PATCH(json);

  Serial.print("PATCH Firebase status ");
  Serial.print(status);
  Serial.print(" -> ");
  Serial.println(statusCode);

  if (statusCode <= 0 || statusCode >= 300) {
    Serial.println(http.getString());
  }

  http.end();
}

void setup() {
  Serial.begin(115200);

  servo1.attach(SERVO_1_PIN);
  servo2.attach(SERVO_2_PIN);
  servo3.attach(SERVO_3_PIN);

  servo1.write(ANGULO_REPOUSO);
  servo2.write(ANGULO_REPOUSO);
  servo3.write(ANGULO_REPOUSO);

  conectarWiFi();

  Serial.println("Sistema de 3 servos iniciado.");
  Serial.println(USAR_FIREBASE ? "Modo Firebase" : "Modo Wokwi com pedidos simulados");
}

void loop() {
  if (millis() - ultimaBusca < INTERVALO_BUSCA_MS) {
    return;
  }

  ultimaBusca = millis();

  Pedido pedido;
  bool encontrouPedido = USAR_FIREBASE ? buscarPedidoFirebase(pedido) : buscarPedidoSimulado(pedido);

  if (!encontrouPedido) {
    Serial.println("Nenhum pedido pendente.");
    return;
  }

  Serial.print("Pedido #");
  Serial.print(pedido.id);
  Serial.print(" | Firebase key: ");
  Serial.print(pedido.firebaseKey);
  Serial.print(" | Servo: ");
  Serial.print(pedido.servo);
  Serial.print(" | Quantidade: ");
  Serial.println(pedido.quantidade);

  atualizarStatusFirebase(pedido, "executando");

  if (acionarServo(pedido.servo, pedido.quantidade)) {
    atualizarStatusFirebase(pedido, "concluido");
  } else {
    atualizarStatusFirebase(pedido, "erro", "Servo invalido recebido pelo ESP32");
  }
}
