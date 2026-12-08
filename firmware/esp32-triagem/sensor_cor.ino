#include "config.h"

void iniciarSensorCor() {
  pinMode(TCS_S0, OUTPUT);
  pinMode(TCS_S1, OUTPUT);
  pinMode(TCS_S2, OUTPUT);
  pinMode(TCS_S3, OUTPUT);
  pinMode(TCS_OUT, INPUT);
  digitalWrite(TCS_S0, HIGH);  // Escala de frequência de 20%.
  digitalWrite(TCS_S1, LOW);
}

float lerCanal(int s2, int s3) {
  digitalWrite(TCS_S2, s2);
  digitalWrite(TCS_S3, s3);
  delay(10);
  pulseIn(TCS_OUT, LOW, 30000);  // Descarta o primeiro pulso após trocar o filtro.
  unsigned long soma = 0;
  for (int i = 0; i < 4; ++i) {
    unsigned long pulso = pulseIn(TCS_OUT, LOW, 30000);
    if (pulso == 0) return 0;
    soma += pulso;
  }
  // Pulsos mais curtos indicam maior intensidade dessa cor.
  return 4.0f / soma;
}

bool coresCalibradas() {
  for (const auto &referencia : REFERENCIA_COR) {
    float soma = 0;
    for (float canal : referencia) {
      if (canal < 0 || canal > 1) return false;
      soma += canal;
    }
    if (fabsf(soma - 1.0f) > 0.05f) return false;
  }
  return true;
}

int lerCor() {
  float rgb[] = {lerCanal(LOW, LOW), lerCanal(HIGH, HIGH), lerCanal(LOW, HIGH)};
  if (rgb[0] == 0 || rgb[1] == 0 || rgb[2] == 0) {
    Serial.println("TCS3200 sem pulso.");
    return -1;
  }
  float soma = rgb[0] + rgb[1] + rgb[2];
  for (float &canal : rgb) canal /= soma;
  Serial.printf("RGB normalizado: %.3f %.3f %.3f\n", rgb[0], rgb[1], rgb[2]);

  // Escolhe a referência mais próxima. Rejeita leituras distantes ou ambíguas.
  int melhorCor = -1;
  float menorErro = INFINITY, segundoErro = INFINITY;
  for (int cor = 0; cor < 3; ++cor) {
    float erro = 0;
    for (int canal = 0; canal < 3; ++canal) {
      float diferenca = rgb[canal] - REFERENCIA_COR[cor][canal];
      erro += diferenca * diferenca;
    }
    if (erro < menorErro) {
      segundoErro = menorErro;
      menorErro = erro;
      melhorCor = cor;
    } else {
      segundoErro = min(segundoErro, erro);
    }
  }
  if (sqrtf(menorErro) > ERRO_MAXIMO_COR || segundoErro - menorErro <= 0.001f) return -1;
  return melhorCor;
}