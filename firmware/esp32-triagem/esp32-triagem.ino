#include <Arduino.h>
#include <ESP32Servo.h>
#include <esp_arduino_version.h>
#include <math.h>
#include "config.h"

enum class Estado { Aguarda, Transporta, Separa, AguardaLiberacao, Falha };
Estado estado = Estado::Aguarda;
Servo servos[4];
int pulsos[4] = {1500, 1500, 1500, 1500};
unsigned long ultimaMedida = 0, inicioEsteira = 0;
int errosEco = 0, leiturasLivres = 0;

void motor(int pwm) {
  pwm = constrain(pwm, 0, 255);
  digitalWrite(IN1, pwm ? HIGH : LOW);
  digitalWrite(IN2, LOW);
#if ESP_ARDUINO_VERSION_MAJOR >= 3
  ledcWrite(ENA, pwm);
#else
  ledcWrite(4, pwm);
#endif
}

void falhar(const char *motivo) {
  motor(0); estado = Estado::Falha;
  Serial.printf("PARADO: %s. Verifique e reinicie o ESP32.\n", motivo);
}

float distancia() {
  digitalWrite(TRIG, LOW); delayMicroseconds(2);
  digitalWrite(TRIG, HIGH); delayMicroseconds(10); digitalWrite(TRIG, LOW);
  unsigned long eco = pulseIn(ECHO, HIGH, 30000);
  return eco ? eco * 0.0343f / 2.0f : -1.0f;
}

float canal(int s2, int s3) {
  digitalWrite(TCS_S2, s2); digitalWrite(TCS_S3, s3); delay(10);
  pulseIn(TCS_OUT, LOW, 30000); // descarta transicao anterior
  unsigned long total = 0;
  for (int i=0; i<4; ++i) {
    unsigned long p = pulseIn(TCS_OUT, LOW, 30000);
    if (!p) return 0;
    total += p;
  }
  return 4000000.0f / total; // frequencia relativa, com duty cycle aproximadamente 50%
}

int lerCor() {
  float v[3] = {canal(LOW,LOW), canal(HIGH,HIGH), canal(LOW,HIGH)};
  float soma = v[0]+v[1]+v[2];
  if (v[0] <= 0 || v[1] <= 0 || v[2] <= 0 || soma <= 0) return -1;
  for (float &c : v) c /= soma;
  Serial.printf("RGB normalizado: %.3f %.3f %.3f\n",v[0],v[1],v[2]);
  int melhor = -1; float menor = 1000, segundo = 1000;
  for (int cor=0; cor<3; ++cor) {
    float erro = 0, refSoma = 0;
    for (int c=0;c<3;++c) { float d=v[c]-REFERENCIA_COR[cor][c]; erro+=d*d; refSoma+=REFERENCIA_COR[cor][c]; }
    if (refSoma < 0.95f || refSoma > 1.05f) return -1;
    if (erro < menor) { segundo=menor; menor=erro; melhor=cor; } else if (erro < segundo) segundo=erro;
  }
  return (sqrtf(menor) <= ERRO_MAXIMO_COR && segundo-menor > 0.001f) ? melhor : -1;
}

bool poseValida(const Pose &p) {
  for(int i=0;i<4;++i) if(p.us[i]<PULSO_MIN[i] || p.us[i]>PULSO_MAX[i]) return false;
  return true;
}
bool configuracaoValida() {
  if (DISTANCIA_PARADA_CM >= DISTANCIA_ENTRADA_CM || DISTANCIA_LIBERACAO_CM <= DISTANCIA_ENTRADA_CM ||
      PWM_MIN < 1 || PWM_MAX > 255 || PWM_MIN > PWM_MAX || PASSO_US <= 0) return false;
  if (!poseValida(REPOUSO) || !poseValida(PEGAR_ABERTO) || !poseValida(PEGAR_FECHADO) || !poseValida(LEVANTAR)) return false;
  for (int cor=0; cor<3; ++cor) {
    if (!poseValida(DESTINO_FECHADO[cor]) || !poseValida(DESTINO_ABERTO[cor])) return false;
    float soma=0;
    for (int c=0;c<3;++c) { if (REFERENCIA_COR[cor][c]<0 || REFERENCIA_COR[cor][c]>1) return false; soma+=REFERENCIA_COR[cor][c]; }
    if (soma<0.95f || soma>1.05f) return false;
  }
  return true;
}
bool mover(const Pose &p) {
  if (!poseValida(p)) return false;
  bool chegou = false;
  while (!chegou) {
    chegou = true;
    for(int i=0;i<4;++i) {
      int d=p.us[i]-pulsos[i];
      if(d) { pulsos[i] += constrain(d,-PASSO_US,PASSO_US); servos[i].writeMicroseconds(pulsos[i]); chegou=false; }
    }
    delay(INTERVALO_PASSO_MS);
  }
  delay(PAUSA_POSE_MS); return true;
}

bool separar(int cor) {
  return mover(PEGAR_ABERTO) && mover(PEGAR_FECHADO) && mover(LEVANTAR)
      && mover(DESTINO_FECHADO[cor]) && mover(DESTINO_ABERTO[cor]) && mover(REPOUSO);
}

void setup() {
  Serial.begin(115200);
  pinMode(TRIG,OUTPUT); pinMode(ECHO,INPUT);
  pinMode(IN1,OUTPUT); pinMode(IN2,OUTPUT);
#if ESP_ARDUINO_VERSION_MAJOR >= 3
  ledcAttachChannel(ENA, 1000, 8, 4);
#else
  ledcSetup(4, 1000, 8); ledcAttachPin(ENA, 4);
#endif
  motor(0);
  pinMode(TCS_S0,OUTPUT); pinMode(TCS_S1,OUTPUT); pinMode(TCS_S2,OUTPUT); pinMode(TCS_S3,OUTPUT); pinMode(TCS_OUT,INPUT);
  digitalWrite(TCS_S0,HIGH); digitalWrite(TCS_S1,LOW);
  if (!COMISSIONADO) { Serial.println("BLOQUEADO: calibre e habilite COMISSIONADO em config.h."); estado=Estado::Falha; return; }
  if (!configuracaoValida()) { falhar("configuracao invalida; calibre poses e cores"); return; }
  for(int i=0;i<4;++i) { servos[i].setPeriodHertz(50); servos[i].attach(PINOS_SERVO[i],PULSO_MIN[i],PULSO_MAX[i]); pulsos[i]=REPOUSO.us[i]; servos[i].writeMicroseconds(pulsos[i]); }
}

void loop() {
  if (estado==Estado::Falha) {
    if (!COMISSIONADO && millis()-ultimaMedida >= 3000) {
      ultimaMedida=millis(); Serial.printf("Calibracao - distancia: %.1f cm\n", distancia()); lerCor();
    }
    delay(100); return;
  }
  if (millis()-ultimaMedida<120) return;
  ultimaMedida=millis();
  float d=distancia();
  if(d<0) {
    if(estado==Estado::Transporta) { motor(0); if(++errosEco>=3) falhar("HC-SR04 sem eco"); }
    return;
  }
  errosEco=0;
  Serial.printf("Distancia: %.1f cm\n",d);
  if(estado==Estado::Aguarda && d<=DISTANCIA_ENTRADA_CM && d>DISTANCIA_PARADA_CM) {
    inicioEsteira=millis(); estado=Estado::Transporta;
  }
  if(estado==Estado::Transporta) {
    if(millis()-inicioEsteira>TEMPO_MAXIMO_ESTEIRA_MS) { falhar("tempo de esteira excedido"); return; }
    if(d<=DISTANCIA_PARADA_CM) { motor(0); estado=Estado::Separa; delay(300); }
    else { float proporcao=constrain((d-DISTANCIA_PARADA_CM)/(DISTANCIA_ENTRADA_CM-DISTANCIA_PARADA_CM),0.0f,1.0f); motor(PWM_MIN+(PWM_MAX-PWM_MIN)*proporcao); }
  }
  if(estado==Estado::Separa) {
    int cor=lerCor();
    if(cor<0) { falhar("cor desconhecida ou nao calibrada"); return; }
    Serial.printf("Destino %d: 0 vermelho, 1 verde, 2 azul\n",cor);
    if(!separar(cor)) { falhar("pose invalida"); return; }
    estado=Estado::AguardaLiberacao; leiturasLivres=0;
  }
  if(estado==Estado::AguardaLiberacao) {
    leiturasLivres = d>DISTANCIA_LIBERACAO_CM ? leiturasLivres+1 : 0;
    if(leiturasLivres>=3) estado=Estado::Aguarda;
  }
}
