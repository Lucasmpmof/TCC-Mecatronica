#include <ESP32Servo.h>
#include "config.h"

Servo servos[4];
int atual[4] = {REPOUSO.base, REPOUSO.extensao, REPOUSO.altura, GARRA_ABERTA};

void escreverAngulo(int eixo, int graus) {
  // A garra é o quarto servo: usa a escala de 180°, limitada à primeira metade.
  int curso = (eixo == 3) ? 180 : 270;
  int limite = (eixo == 3) ? 90 : 270;
  int pulso = map(constrain(graus, 0, limite), 0, curso, PULSO_MIN[eixo], PULSO_MAX[eixo]);
  servos[eixo].writeMicroseconds(pulso);
}

void iniciarBraco() {
  for (int eixo = 0; eixo < 4; ++eixo) {
    if (PULSO_MIN[eixo] >= PULSO_MAX[eixo]) pararComFalha("limites de pulso invertidos");
    servos[eixo].setPeriodHertz(50);
    servos[eixo].attach(PINOS_SERVO[eixo], PULSO_MIN[eixo], PULSO_MAX[eixo]);
    if (!servos[eixo].attached()) pararComFalha("servo indisponivel");
    escreverAngulo(eixo, atual[eixo]);
  }
  delay(1000);
}

void moverSuave(Posicao posicao, int garra) {
  int alvo[4] = {posicao.base, posicao.extensao, posicao.altura, garra};
  int maiorDistancia = 0;
  for (int eixo = 0; eixo < 4; ++eixo) {
    maiorDistancia = max(maiorDistancia, abs(alvo[eixo] - atual[eixo]));
  }

  // O eixo com maior percurso define quantos passos os quatro farão juntos.
  int passos = (maiorDistancia + PASSO_GRAUS - 1) / PASSO_GRAUS;
  for (int passo = 1; passo <= passos; ++passo) {
    for (int eixo = 0; eixo < 4; ++eixo) {
      int graus = atual[eixo] + (alvo[eixo] - atual[eixo]) * passo / passos;
      escreverAngulo(eixo, graus);
    }
    delay(TEMPO_PASSO_MS);
  }
  for (int eixo = 0; eixo < 4; ++eixo) atual[eixo] = alvo[eixo];
}

void guardarBloco(Posicao destino) {
  Posicao sobreDestino = {destino.base, ERGUIDO.extensao, ERGUIDO.altura};

  moverSuave(COLETA, GARRA_ABERTA);
  delay(PAUSA_MS);
  moverSuave(COLETA, GARRA_FECHADA);
  delay(PAUSA_MS);

  moverSuave(ERGUIDO, GARRA_FECHADA);
  moverSuave(sobreDestino, GARRA_FECHADA);
  moverSuave(destino, GARRA_FECHADA);
  delay(PAUSA_MS);
  moverSuave(destino, GARRA_ABERTA);
  delay(PAUSA_MS);

  moverSuave(sobreDestino, GARRA_ABERTA);
  moverSuave(REPOUSO, GARRA_ABERTA);
  delay(PAUSA_MS);
}
