#include <Arduino.h>
#include <ESP32PWM.h>
#include "config.h"

ESP32PWM pwmEsteira;

float medirDistanciaCm() {
  digitalWrite(TRIG, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG, LOW);

  unsigned long tempoEco = pulseIn(ECHO, HIGH, 30000);
  if (tempoEco == 0) return -1;  // Nenhum eco recebido.
  return tempoEco / 58.0f;        // Cerca de 58 µs para o som ir e voltar por cm.
}

void pararComFalha(const char *motivo) {
  digitalWrite(IN1, LOW);
  if (pwmEsteira.attached()) pwmEsteira.write(0);
  Serial.printf("Parado: %s. Confira a montagem e reinicie.\n", motivo);
  while (true) delay(1000);
}

void transportarAteSensor(float distancia) {
  unsigned long inicio = millis();
  int falhasDeEco = 0;

  while (true) {
    if (millis() - inicio >= TEMPO_MAXIMO_ESTEIRA_MS) pararComFalha("tempo de esteira excedido");
    if (distancia < 0) {
      pwmEsteira.write(0);
      if (++falhasDeEco >= 3) pararComFalha("tres leituras sem eco");
    } else {
      if (distancia <= DISTANCIA_PARADA_CM) break;
      falhasDeEco = 0;
      // A 40 cm usa PWM_MAX. Ao se aproximar de 8 cm, reduz até PWM_MIN.
      float fracao = (distancia - DISTANCIA_PARADA_CM) / (DISTANCIA_ENTRADA_CM - DISTANCIA_PARADA_CM);
      int velocidade = PWM_MIN + (PWM_MAX - PWM_MIN) * constrain(fracao, 0.0f, 1.0f);
      pwmEsteira.write(velocidade);
    }
    delay(120);
    distancia = medirDistanciaCm();
    Serial.printf("Distancia: %.1f cm\n", distancia);
  }
  pwmEsteira.write(0);
}

void aguardarPistaLivre() {
  int leiturasLivres = 0;
  while (leiturasLivres < 3) {
    delay(120);
    if (medirDistanciaCm() > DISTANCIA_LIBERACAO_CM) ++leiturasLivres;
    else leiturasLivres = 0;
  }
}

void setup() {
  Serial.begin(115200);
  pinMode(TRIG, OUTPUT);
  digitalWrite(TRIG, LOW);
  pinMode(ECHO, INPUT);
  pinMode(ENA, OUTPUT);
  digitalWrite(ENA, LOW);
  pinMode(IN1, OUTPUT);
  pinMode(IN2, OUTPUT);
  digitalWrite(IN1, LOW);
  digitalWrite(IN2, LOW);
  iniciarSensorCor();

  if (!COMISSIONADO) {
    Serial.println("Calibracao: observe a distancia e copie o RGB de cada bloco.");
    return;
  }
  if (!coresCalibradas()) pararComFalha("preencha REFERENCIA_COR em config.h");
  pwmEsteira.attachPin(ENA, 1000, 8);
  if (!pwmEsteira.attached()) pararComFalha("PWM da esteira indisponivel");
  pwmEsteira.write(0);
  iniciarBraco();
  digitalWrite(IN1, HIGH);  // Sentido fixo. O pino ENA controla a velocidade.
}

void loop() {
  delay(120);  // Intervalo entre disparos do ultrassom.
  float distancia = medirDistanciaCm();
  Serial.printf("Distancia: %.1f cm\n", distancia);
  if (!COMISSIONADO) {
    lerCor();
    delay(3000);
    return;
  }

  if (distancia <= DISTANCIA_PARADA_CM || distancia > DISTANCIA_ENTRADA_CM) return;

  transportarAteSensor(distancia);
  delay(300);  // Deixa o bloco parar antes de ler a cor.
  int cor = lerCor();
  if (cor < 0) pararComFalha("cor desconhecida");

  Serial.printf("Destino %d (1 vermelho, 2 verde, 3 azul)\n", cor + 1);
  guardarBloco(DESTINOS[cor]);
  aguardarPistaLivre();
}
