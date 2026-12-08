#pragma once

// Deixe false enquanto mede as cores e confere a montagem.
constexpr bool COMISSIONADO = false;

// Mesmos pinos do teste do braço: base, extensão, altura e garra.
constexpr int PINOS_SERVO[4] = {23, 5, 13, 12};
constexpr int TRIG = 18, ECHO = 19;
constexpr int ENA = 25, IN1 = 26, IN2 = 17;
constexpr int TCS_S0 = 13, TCS_S1 = 27, TCS_S2 = 14, TCS_S3 = 32, TCS_OUT = 35;

constexpr float DISTANCIA_ENTRADA_CM = 40;
constexpr float DISTANCIA_PARADA_CM = 8;
constexpr float DISTANCIA_LIBERACAO_CM = 45;
constexpr int PWM_MIN = 130, PWM_MAX = 230;
constexpr unsigned long TEMPO_MAXIMO_ESTEIRA_MS = 30000;

// Ângulos do teste que funcionou. O braço tem três juntas de 270° e uma garra de 180°.
struct Posicao {
  int base, extensao, altura;
};
constexpr Posicao REPOUSO = {135, 135, 135};
constexpr Posicao COLETA = {135, 110, 190};
constexpr Posicao ERGUIDO = {135, 135, 85};
constexpr Posicao DESTINOS[] = {
  {20, 100, 185},   // Vermelho
  {135, 145, 180},  // Verde
  {250, 115, 195}   // Azul
};
constexpr int GARRA_ABERTA = 85, GARRA_FECHADA = 15;
constexpr int PULSO_MIN[4] = {500, 500, 500, 500};
constexpr int PULSO_MAX[4] = {2500, 2500, 2500, 2500};
constexpr int PASSO_GRAUS = 2, TEMPO_PASSO_MS = 15, PAUSA_MS = 700;

// Copie do Monitor Serial a média RGB de cada bloco na posição de leitura.
constexpr float REFERENCIA_COR[3][3] = {
  {0, 0, 0},  // Bloco vermelho
  {0, 0, 0},  // Bloco verde
  {0, 0, 0}   // Bloco azul
};
constexpr float ERRO_MAXIMO_COR = 0.12f;

static_assert(DISTANCIA_PARADA_CM < DISTANCIA_ENTRADA_CM &&
              DISTANCIA_ENTRADA_CM < DISTANCIA_LIBERACAO_CM, "Confira as distancias da esteira.");
static_assert(PWM_MIN > 0 && PWM_MIN <= PWM_MAX && PWM_MAX <= 255, "PWM deve ficar entre 1 e 255.");
static_assert(PASSO_GRAUS > 0, "O passo do braco deve ser positivo.");

constexpr bool poseDentroDoCurso(Posicao p) {
  return p.base >= 0 && p.base <= 270 && p.extensao >= 0 && p.extensao <= 270 &&
         p.altura >= 0 && p.altura <= 270;
}
static_assert(poseDentroDoCurso(REPOUSO) && poseDentroDoCurso(COLETA) && poseDentroDoCurso(ERGUIDO) &&
              poseDentroDoCurso(DESTINOS[0]) && poseDentroDoCurso(DESTINOS[1]) && poseDentroDoCurso(DESTINOS[2]),
              "Cada junta do braco aceita de 0 a 270 graus.");
static_assert(GARRA_ABERTA >= 0 && GARRA_ABERTA <= 90 && GARRA_FECHADA >= 0 && GARRA_FECHADA <= 90,
              "A garra aceita de 0 a 90 graus.");
