#pragma once
#include <Arduino.h>

// Conferir cada pino na montagem; GPIO 4, 5 e 15 influenciam o boot.
constexpr int TRIG = 19, ECHO = 21;
constexpr int ENA = 26, IN1 = 23, IN2 = 22;
constexpr int TCS_S0 = 13, TCS_S1 = 27, TCS_S2 = 14, TCS_S3 = 32, TCS_OUT = 35;
constexpr int PINOS_SERVO[4] = {18, 5, 4, 15};
constexpr float DISTANCIA_ENTRADA_CM = 40.0f;
constexpr float DISTANCIA_PARADA_CM = 8.0f;
constexpr float DISTANCIA_LIBERACAO_CM = 45.0f;
constexpr int PWM_MIN = 130, PWM_MAX = 230;
constexpr unsigned long TEMPO_MAXIMO_ESTEIRA_MS = 30000;

// Comissionamento obrigatório: substituir os pulsos e as cores por medidas reais.
// 1500 us e os valores RGB abaixo são placeholders, não posições de trabalho.
constexpr bool COMISSIONADO = false;
constexpr int PULSO_MIN[4] = {500, 500, 500, 500};
constexpr int PULSO_MAX[4] = {2500, 2500, 2500, 2500};
struct Pose { int us[4]; };
constexpr Pose REPOUSO = {{1500, 1500, 1500, 1500}};
constexpr Pose PEGAR_ABERTO = {{1500, 1500, 1500, 1500}};
constexpr Pose PEGAR_FECHADO = {{1500, 1500, 1500, 1500}};
constexpr Pose LEVANTAR = {{1500, 1500, 1500, 1500}};
constexpr Pose DESTINO_FECHADO[3] = {
  {{1500,1500,1500,1500}}, {{1500,1500,1500,1500}}, {{1500,1500,1500,1500}}
};
constexpr Pose DESTINO_ABERTO[3] = {
  {{1500,1500,1500,1500}}, {{1500,1500,1500,1500}}, {{1500,1500,1500,1500}}
};
// Leitura de referência normalizada R,G,B para vermelho, verde e azul.
constexpr float REFERENCIA_COR[3][3] = {{0,0,0}, {0,0,0}, {0,0,0}};
constexpr float ERRO_MAXIMO_COR = 0.12f;
constexpr int PASSO_US = 5;
constexpr unsigned long INTERVALO_PASSO_MS = 20, PAUSA_POSE_MS = 500;
