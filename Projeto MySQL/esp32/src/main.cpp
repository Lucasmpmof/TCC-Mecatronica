#include <Arduino.h>
#include <ArduinoJson.h>
#include <DHT.h>
#include <HTTPClient.h>
#include <WiFi.h>

const char *WIFI_SSID = "Wokwi-GUEST";
const char *WIFI_PASSWORD = "";

// Troque por uma URL acessivel pelo ESP32.
// No hardware real, use algo como: http://192.168.0.10:8000
// No Wokwi, 127.0.0.1 nao e o seu computador.
const char *API_BASE_URL = "http://192.168.18.1:8000";
const char *DISPOSITIVO_ID = "esp32-01";

const int DHT_PIN = 15;
const int LED_PIN = 2;
const unsigned long INTERVALO_ENVIO_MS = 10000;

DHT dht(DHT_PIN, DHT22);
unsigned long ultimoEnvio = 0;

void conectarWiFi() {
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

void enviarLeitura(float temperatura, float umidade) {
  HTTPClient http;
  String url = String(API_BASE_URL) + "/leituras";

  JsonDocument body;
  body["dispositivo_id"] = DISPOSITIVO_ID;
  body["temperatura"] = temperatura;
  body["umidade"] = umidade;
  body["origem"] = "esp32";

  String json;
  serializeJson(body, json);

  http.begin(url);
  http.addHeader("Content-Type", "application/json");
  int statusCode = http.POST(json);

  Serial.print("POST /leituras -> ");
  Serial.println(statusCode);

  if (statusCode > 0) {
    Serial.println(http.getString());
  }

  http.end();
}

void buscarComando() {
  HTTPClient http;
  String url = String(API_BASE_URL) + "/esp32/" + DISPOSITIVO_ID + "/comando";

  http.begin(url);
  int statusCode = http.GET();

  Serial.print("GET /comando -> ");
  Serial.println(statusCode);

  if (statusCode == 200) {
    String resposta = http.getString();
    Serial.println(resposta);

    JsonDocument doc;
    DeserializationError error = deserializeJson(doc, resposta);
    if (!error && doc["pendente"] == true) {
      String atuador = doc["atuador"] | "";
      String estado = doc["estado"] | "";

      if (atuador == "led") {
        digitalWrite(LED_PIN, estado == "ligar" ? HIGH : LOW);
      }
    }
  }

  http.end();
}

void setup() {
  Serial.begin(115200);
  pinMode(LED_PIN, OUTPUT);
  dht.begin();
  conectarWiFi();
}

void loop() {
  if (millis() - ultimoEnvio >= INTERVALO_ENVIO_MS) {
    ultimoEnvio = millis();

    float temperatura = dht.readTemperature();
    float umidade = dht.readHumidity();

    if (!isnan(temperatura) && !isnan(umidade)) {
      enviarLeitura(temperatura, umidade);
    }

    buscarComando();
  }
}
