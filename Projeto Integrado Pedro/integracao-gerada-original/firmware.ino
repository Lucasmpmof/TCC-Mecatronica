// ============================================================
// firmware.ino — ESP32
// Lê a fila do Firebase RTDB, aciona servos, retorna status
// ao Laravel via HTTP.
//
// Estrutura esperada no Firebase /fila/<key>:
//   { produto, quantidade, servo, pedido_id, status, timestamp }
// ============================================================

#include <Arduino.h>
#include <WiFi.h>
#include <FirebaseESP32.h>   // biblioteca: Firebase ESP32 Client (mobizt)
#include <ESP32Servo.h>      // biblioteca: ESP32Servo
#include <HTTPClient.h>
#include <ArduinoJson.h>     // biblioteca: ArduinoJson

// ──────────────────────────────────────────────────────────
// CONFIGURAÇÃO — altere conforme o seu ambiente
// ──────────────────────────────────────────────────────────
#define WIFI_SSID       "SEU_WIFI"
#define WIFI_PASS       "SUA_SENHA"

// Firebase
#define FIREBASE_HOST   "tcc-teste2-ddf7b-default-rtdb.firebaseio.com"
#define FIREBASE_SECRET "SEU_DATABASE_SECRET"

// URL base da API Laravel (sem barra no final)
#define LARAVEL_URL     "http://SEU_IP_OU_DOMINIO/api"

// Pinos dos servos
#define PINO_SERVO_1  13
#define PINO_SERVO_2  12
#define PINO_SERVO_3  14

// Ângulos
#define ANGULO_NEUTRO   0
#define ANGULO_EMPURRAR 90

// Tempos (ms)
#define TEMPO_EMPURRAR 600
#define TEMPO_RETORNAR 400
// ──────────────────────────────────────────────────────────

FirebaseData   fbData;
FirebaseConfig fbConfig;
FirebaseAuth   fbAuth;

Servo servo1, servo2, servo3;

// ============================================================
// Estrutura de um pedido lido do Firebase
// ============================================================
struct Pedido {
  String firebaseKey;
  String produto;
  int    quantidade;
  int    servo;
  int    pedidoId;
};

// ============================================================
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

// ============================================================
void loop() {
  Pedido p = buscarProximoPedido();

  if (p.firebaseKey == "") {
    Serial.println("[ESP32] Fila vazia. Aguardando...");
    delay(2000);
    return;
  }

  Serial.printf("[ESP32] Processando pedido ID %d (Firebase: %s)\n", p.pedidoId, p.firebaseKey.c_str());

  // 1. Informa Laravel que está executando
  notificarLaravel(p.pedidoId, "executando", "");

  // 2. Atualiza status no Firebase
  atualizarStatusFirebase(p.firebaseKey, "executando");

  // 3. Aciona o servo correto pelo número de vezes = quantidade
  bool ok = acionarServo(p.servo, p.quantidade);

  // 4. Notifica Laravel com resultado
  if (ok) {
    notificarLaravel(p.pedidoId, "concluido", "");
    // Laravel já remove da fila do Firebase quando status = concluido
  } else {
    notificarLaravel(p.pedidoId, "erro", "Falha no servo");
    atualizarStatusFirebase(p.firebaseKey, "erro");
  }

  delay(500);
}

// ============================================================
// Wi-Fi
// ============================================================
void conectarWifi() {
  Serial.print("[WiFi] Conectando");
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  while (WiFi.status() != WL_CONNECTED) { delay(500); Serial.print("."); }
  Serial.printf(" OK — IP: %s\n", WiFi.localIP().toString().c_str());
}

// ============================================================
// Firebase
// ============================================================
void configurarFirebase() {
  fbConfig.host = FIREBASE_HOST;
  fbConfig.signer.tokens.legacy_token = FIREBASE_SECRET;
  Firebase.begin(&fbConfig, &fbAuth);
  Firebase.reconnectWiFi(true);
  Serial.println("[Firebase] Configurado.");
}

// ============================================================
// Busca o pedido mais antigo com status "aguardando" na fila
// ============================================================
Pedido buscarProximoPedido() {
  Pedido resultado;
  resultado.firebaseKey = "";
  long menorTimestamp = LONG_MAX;

  if (!Firebase.getJSON(fbData, "/fila")) {
    Serial.println("[Firebase] Erro ao ler fila: " + fbData.errorReason());
    return resultado;
  }

  FirebaseJson& json  = fbData.jsonObject();
  size_t        total = json.iteratorBegin();

  for (size_t i = 0; i < total; i++) {
    String key, rawValue; int type;
    json.iteratorGet(i, type, key, rawValue);

    if (!Firebase.getJSON(fbData, "/fila/" + key)) continue;
    FirebaseJson& pJson = fbData.jsonObject();

    FirebaseJsonData statusField, tsField, servoField, qtyField, idField;
    pJson.get(statusField,   "status");
    pJson.get(tsField,       "timestamp");
    pJson.get(servoField,    "servo");
    pJson.get(qtyField,      "quantidade");
    pJson.get(idField,       "pedido_id");

    if (statusField.stringValue != "aguardando") continue;

    long ts = tsField.to<long>();
    if (ts < menorTimestamp) {
      menorTimestamp           = ts;
      resultado.firebaseKey    = key;
      resultado.servo          = servoField.to<int>();
      resultado.quantidade     = qtyField.to<int>();
      resultado.pedidoId       = idField.to<int>();
    }
  }

  json.iteratorEnd();
  return resultado;
}

// ============================================================
// Aciona o servo correto N vezes
// ============================================================
bool acionarServo(int servoNum, int vezes) {
  Servo* s = nullptr;
  if      (servoNum == 1) s = &servo1;
  else if (servoNum == 2) s = &servo2;
  else if (servoNum == 3) s = &servo3;
  else {
    Serial.printf("[Servo] Número inválido: %d\n", servoNum);
    return false;
  }

  Serial.printf("[Servo] Acionando servo %d por %d vez(es)\n", servoNum, vezes);
  for (int i = 0; i < vezes; i++) {
    s->write(ANGULO_EMPURRAR);
    delay(TEMPO_EMPURRAR);
    s->write(ANGULO_NEUTRO);
    delay(TEMPO_RETORNAR);
  }
  return true;
}

// ============================================================
// Atualiza o status do pedido no Firebase
// ============================================================
void atualizarStatusFirebase(const String& key, const String& status) {
  Firebase.setString(fbData, "/fila/" + key + "/status", status);
}

// ============================================================
// Notifica o Laravel via POST /api/pedidos/{id}/status
// ============================================================
void notificarLaravel(int pedidoId, const String& status, const String& errMsg) {
  if (WiFi.status() != WL_CONNECTED) return;

  HTTPClient http;
  String url = String(LARAVEL_URL) + "/pedidos/" + pedidoId + "/status";
  http.begin(url);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("Accept",       "application/json");

  StaticJsonDocument<200> doc;
  doc["status"]   = status;
  if (errMsg.length() > 0) doc["erro_msg"] = errMsg;

  String body;
  serializeJson(doc, body);

  int code = http.POST(body);
  Serial.printf("[Laravel] POST %s → %d\n", url.c_str(), code);
  http.end();
}
