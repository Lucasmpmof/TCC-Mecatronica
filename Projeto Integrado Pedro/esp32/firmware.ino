// ESP32 - Integra Laravel + Firebase + servos.
// Le /fila no Firebase RTDB, aciona servo e avisa o Laravel.

#include <Arduino.h>
#include <WiFi.h>
#include <FirebaseESP32.h>
#include <ESP32Servo.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>

#define WIFI_SSID       "SEU_WIFI"
#define WIFI_PASS       "SUA_SENHA"

#define FIREBASE_HOST   "tcc-teste2-ddf7b-default-rtdb.firebaseio.com"
#define FIREBASE_SECRET "SEU_DATABASE_SECRET"

// Exemplo local: http://192.168.0.10:8081/api
#define LARAVEL_URL     "http://SEU_IP_OU_DOMINIO/api"

#define PINO_SERVO_1  13
#define PINO_SERVO_2  12
#define PINO_SERVO_3  14

#define ANGULO_NEUTRO   0
#define ANGULO_EMPURRAR 90
#define TEMPO_EMPURRAR 600
#define TEMPO_RETORNAR 400

FirebaseData fbData;
FirebaseConfig fbConfig;
FirebaseAuth fbAuth;

Servo servo1;
Servo servo2;
Servo servo3;

struct Pedido {
  String firebaseKey;
  int quantidade;
  int servo;
  int pedidoId;
};

void conectarWifi();
void configurarFirebase();
Pedido buscarProximoPedido();
bool acionarServo(int servoNum, int vezes);
void atualizarStatusFirebase(const String& key, const String& status);
void notificarLaravel(int pedidoId, const String& status, const String& errMsg);

void setup() {
  Serial.begin(115200);

  servo1.attach(PINO_SERVO_1);
  servo2.attach(PINO_SERVO_2);
  servo3.attach(PINO_SERVO_3);

  servo1.write(ANGULO_NEUTRO);
  servo2.write(ANGULO_NEUTRO);
  servo3.write(ANGULO_NEUTRO);

  conectarWifi();
  configurarFirebase();
}

void loop() {
  Pedido pedido = buscarProximoPedido();

  if (pedido.firebaseKey == "") {
    Serial.println("[ESP32] Fila vazia.");
    delay(2000);
    return;
  }

  notificarLaravel(pedido.pedidoId, "executando", "");
  atualizarStatusFirebase(pedido.firebaseKey, "executando");

  bool ok = acionarServo(pedido.servo, pedido.quantidade);

  if (ok) {
    notificarLaravel(pedido.pedidoId, "concluido", "");
  } else {
    notificarLaravel(pedido.pedidoId, "erro", "Falha no servo");
    atualizarStatusFirebase(pedido.firebaseKey, "erro");
  }

  delay(500);
}

void conectarWifi() {
  Serial.print("[WiFi] Conectando");
  WiFi.begin(WIFI_SSID, WIFI_PASS);

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.printf(" OK - IP: %s\n", WiFi.localIP().toString().c_str());
}

void configurarFirebase() {
  fbConfig.host = FIREBASE_HOST;
  fbConfig.signer.tokens.legacy_token = FIREBASE_SECRET;
  Firebase.begin(&fbConfig, &fbAuth);
  Firebase.reconnectWiFi(true);
}

Pedido buscarProximoPedido() {
  Pedido resultado;
  resultado.firebaseKey = "";
  long menorTimestamp = LONG_MAX;

  if (!Firebase.getJSON(fbData, "/fila")) {
    Serial.println("[Firebase] Erro: " + fbData.errorReason());
    return resultado;
  }

  FirebaseJson& json = fbData.jsonObject();
  size_t total = json.iteratorBegin();

  for (size_t i = 0; i < total; i++) {
    String key;
    String rawValue;
    int type;
    json.iteratorGet(i, type, key, rawValue);

    if (!Firebase.getJSON(fbData, "/fila/" + key)) continue;

    FirebaseJson& item = fbData.jsonObject();
    FirebaseJsonData statusField;
    FirebaseJsonData tsField;
    FirebaseJsonData servoField;
    FirebaseJsonData qtyField;
    FirebaseJsonData idField;

    item.get(statusField, "status");
    item.get(tsField, "timestamp");
    item.get(servoField, "servo");
    item.get(qtyField, "quantidade");
    item.get(idField, "pedido_id");

    if (statusField.stringValue != "aguardando") continue;

    long ts = tsField.to<long>();
    if (ts < menorTimestamp) {
      menorTimestamp = ts;
      resultado.firebaseKey = key;
      resultado.servo = servoField.to<int>();
      resultado.quantidade = qtyField.to<int>();
      resultado.pedidoId = idField.to<int>();
    }
  }

  json.iteratorEnd();
  return resultado;
}

bool acionarServo(int servoNum, int vezes) {
  Servo* servo = nullptr;

  if (servoNum == 1) servo = &servo1;
  if (servoNum == 2) servo = &servo2;
  if (servoNum == 3) servo = &servo3;

  if (!servo) return false;

  for (int i = 0; i < vezes; i++) {
    servo->write(ANGULO_EMPURRAR);
    delay(TEMPO_EMPURRAR);
    servo->write(ANGULO_NEUTRO);
    delay(TEMPO_RETORNAR);
  }

  return true;
}

void atualizarStatusFirebase(const String& key, const String& status) {
  Firebase.setString(fbData, "/fila/" + key + "/status", status);
}

void notificarLaravel(int pedidoId, const String& status, const String& errMsg) {
  if (WiFi.status() != WL_CONNECTED) return;

  HTTPClient http;
  String url = String(LARAVEL_URL) + "/pedidos/" + pedidoId + "/status";
  http.begin(url);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("Accept", "application/json");

  StaticJsonDocument<200> doc;
  doc["status"] = status;
  if (errMsg.length() > 0) doc["erro_msg"] = errMsg;

  String body;
  serializeJson(doc, body);

  int code = http.POST(body);
  Serial.printf("[Laravel] %s -> %d\n", url.c_str(), code);
  http.end();
}
