#include <Arduino.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>
#include <HTTPClient.h>
#include <Preferences.h>
#include <WiFi.h>
#include <WiFiClientSecure.h>

// ESP32 da dispensa: controla somente os tres servos SG90.
// A esteira, os sensores e o braco utilizam outro ESP32 e outro firmware.
// Fluxo principal do TCC:
// Este firmware consome /fila no Firebase RTDB e atualiza o status do pedido.
// O site S.A.R.A. atual salva no MySQL e expoe uma API separada; a ponte entre
// os dois contratos ainda precisa ser implementada.
const bool USAR_FIREBASE = true;

const char *WIFI_SSID = "Wokwi-GUEST";
const char *WIFI_PASSWORD = "";

const char *FIREBASE_DATABASE_URL = "https://tcc-teste2-ddf7b-default-rtdb.firebaseio.com";

// Use um token autorizado pelas regras do Firebase. Nunca use valores de exemplo
// ou deixe a fila publica em uma demonstracao conectada a Internet.
const char *FIREBASE_AUTH = "";

const char *DISPOSITIVO_ID = "esp32-01";

const int SERVO_1_PIN = 13;
const int SERVO_2_PIN = 27;
const int SERVO_3_PIN = 14;

// Valores iniciais de ensaio, nao posicoes mecanicas calibradas.
// Ajuste cada compartimento separadamente antes de montar o mecanismo.
struct ConfiguracaoDispensa {
  int anguloRepouso;
  int anguloAcionado;
  unsigned long tempoAcionadoMs;
  unsigned long tempoRetornoMs;
};
const ConfiguracaoDispensa CONFIG_SERVOS[] = {
  {0, 90, 700, 700},
  {0, 90, 700, 700},
  {0, 90, 700, 700},
};
// Limite do contrato atual; reduza para a capacidade mecanica real.
const int QUANTIDADE_MAXIMA_POR_PEDIDO = 99;
const unsigned long INTERVALO_BUSCA_MS = 3000;

Servo servo1;
Servo servo2;
Servo servo3;
WiFiClientSecure secureClient;
Preferences preferencias;

const char *NVS_NAMESPACE = "tcc_iot";
const char *NVS_PEDIDO_KEY = "pedido_key";
const char *NVS_FASE_KEY = "fase";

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

bool firebaseAuthConfigurado() {
  String token = String(FIREBASE_AUTH);
  return token.length() > 0 && !token.startsWith("COLOQUE_") && !token.startsWith("DEFINA_") && !token.startsWith("SEU_");
}

void salvarEstadoLocal(const String &firebaseKey, const char *fase) {
  preferencias.putString(NVS_PEDIDO_KEY, firebaseKey);
  preferencias.putString(NVS_FASE_KEY, fase);
}

void limparEstadoLocal() {
  preferencias.remove(NVS_PEDIDO_KEY);
  preferencias.remove(NVS_FASE_KEY);
}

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

  if (quantidade < 1 || quantidade > QUANTIDADE_MAXIMA_POR_PEDIDO) {
    Serial.printf("Quantidade invalida: %d (permitido 1 a %d)\n", quantidade, QUANTIDADE_MAXIMA_POR_PEDIDO);
    return false;
  }

  const ConfiguracaoDispensa &config = CONFIG_SERVOS[numeroServo - 1];
  if (config.anguloRepouso < 0 || config.anguloRepouso > 180 ||
      config.anguloAcionado < 0 || config.anguloAcionado > 180) {
    Serial.println("Configuracao de angulo invalida para servo SG90.");
    return false;
  }

  Serial.print("Acionando servo ");
  Serial.print(numeroServo);
  Serial.print(" por ");
  Serial.print(quantidade);
  Serial.println(" vez(es)");

  for (int i = 0; i < quantidade; i++) {
    servo->write(config.anguloAcionado);
    delay(config.tempoAcionadoMs);
    servo->write(config.anguloRepouso);
    delay(config.tempoRetornoMs);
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

  uint64_t menorTimestamp = UINT64_MAX;
  bool encontrou = false;

  for (JsonPair item : doc.as<JsonObject>()) {
    JsonObject dados = item.value().as<JsonObject>();
    const char *status = dados["status"] | "";

    if (!statusDisponivel(status)) {
      continue;
    }

    uint64_t timestamp = dados["timestamp"] | 0ULL;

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

bool atualizarStatusFirebase(const Pedido &pedido, const char *status, const char *erroMsg = nullptr) {
  if (!USAR_FIREBASE || pedido.firebaseKey.length() == 0) {
    return false;
  }

  HTTPClient http;
  String url = firebaseUrl("/fila/" + pedido.firebaseKey + ".json");

  JsonDocument body;
  body["status"] = status;
  body["dispositivo_id"] = DISPOSITIVO_ID;
  body["uptime_ms_dispositivo"] = millis();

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
    http.end();
    return false;
  }

  http.end();
  return true;
}

void reconciliarEstadoLocal() {
  if (!USAR_FIREBASE || !firebaseAuthConfigurado()) {
    return;
  }

  String firebaseKey = preferencias.getString(NVS_PEDIDO_KEY, "");
  String fase = preferencias.getString(NVS_FASE_KEY, "");

  if (firebaseKey.length() == 0 || fase.length() == 0) {
    return;
  }

  Pedido pedido;
  pedido.firebaseKey = firebaseKey;

  if (fase == "concluido_local") {
    Serial.println("Confirmando conclusao pendente apos reinicio.");
    if (atualizarStatusFirebase(pedido, "concluido")) {
      limparEstadoLocal();
    }
    return;
  }

  Serial.println("Reinicio durante acionamento; pedido sera marcado para conferencia manual.");
  if (atualizarStatusFirebase(pedido, "erro", "ESP32 reiniciado durante o acionamento; conferir entrega manualmente.")) {
    limparEstadoLocal();
  }
}

void setup() {
  Serial.begin(115200);

  servo1.attach(SERVO_1_PIN);
  servo2.attach(SERVO_2_PIN);
  servo3.attach(SERVO_3_PIN);

  servo1.write(constrain(CONFIG_SERVOS[0].anguloRepouso, 0, 180));
  servo2.write(constrain(CONFIG_SERVOS[1].anguloRepouso, 0, 180));
  servo3.write(constrain(CONFIG_SERVOS[2].anguloRepouso, 0, 180));

  preferencias.begin(NVS_NAMESPACE, false);
  conectarWiFi();

  if (USAR_FIREBASE && !firebaseAuthConfigurado()) {
    Serial.println("Firebase bloqueado: configure FIREBASE_AUTH com uma credencial valida.");
  }

  reconciliarEstadoLocal();

  Serial.println("ESP32 da dispensa: sistema de 3 servos iniciado.");
  Serial.println(USAR_FIREBASE ? "Modo Firebase" : "Modo Wokwi com pedidos simulados");
}

void loop() {
  if (millis() - ultimaBusca < INTERVALO_BUSCA_MS) {
    return;
  }

  ultimaBusca = millis();

  if (USAR_FIREBASE && !firebaseAuthConfigurado()) {
    Serial.println("Fila Firebase nao consultada: credencial ausente ou de exemplo.");
    return;
  }

  if (USAR_FIREBASE && preferencias.getString(NVS_FASE_KEY, "").length() > 0) {
    reconciliarEstadoLocal();
    return;
  }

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

  if (USAR_FIREBASE && !atualizarStatusFirebase(pedido, "executando")) {
    Serial.println("Pedido nao confirmado como executando; servo nao sera acionado.");
    return;
  }

  if (USAR_FIREBASE) {
    salvarEstadoLocal(pedido.firebaseKey, "executando");
  }

  if (acionarServo(pedido.servo, pedido.quantidade)) {
    if (USAR_FIREBASE) {
      salvarEstadoLocal(pedido.firebaseKey, "concluido_local");

      if (atualizarStatusFirebase(pedido, "concluido")) {
        limparEstadoLocal();
      }
    }
  } else {
    if (USAR_FIREBASE) {
      salvarEstadoLocal(pedido.firebaseKey, "erro_local");
    }

    if (!USAR_FIREBASE || atualizarStatusFirebase(pedido, "erro", "Servo, quantidade ou configuracao invalida")) {
      limparEstadoLocal();
    }
  }
}
