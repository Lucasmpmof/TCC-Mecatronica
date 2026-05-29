#define TRIG 9
#define ECHO 10
#define MOTOR 3

long duracao = 0;
int distancia = 0;

int velocidadeNormal = 255;
int velocidade20cm = 130;
int velocidade10cm = 70;
int velocidadenada = 0;

void setup() {
  pinMode(TRIG, OUTPUT);
  pinMode(ECHO, INPUT);
  pinMode(MOTOR, OUTPUT);
  Serial.begin(9600);
}

int medirDistancia() {
  digitalWrite(TRIG, LOW);
  delayMicroseconds(2);

  digitalWrite(TRIG, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG, LOW);

  duracao = pulseIn(ECHO, HIGH);
  distancia = duracao * 0.034 / 2;

  if (distancia <= 0 || distancia > 400) {
    return 999;
  }

  return distancia;
}

void loop() {
  int d = medirDistancia();

  Serial.print("Distancia: ");
  Serial.println(d);

  if (d > 30 || d == 999) {
    analogWrite(MOTOR, velocidadeNormal);
  }
  else if (d > 20) {
    analogWrite(MOTOR, velocidade20cm);
  }
  else if (d > 10) {
    analogWrite(MOTOR, velocidade10cm);
  }
  else {
    analogWrite(MOTOR, velocidadenada);
    delay(10000);
  }

  delay(200);
}