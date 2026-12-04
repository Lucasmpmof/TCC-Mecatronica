#include <Arduino.h>

// O modo padrao nao configura pinos e nao le sensores. O diagnostico opcional
// apenas le sensores por comando: NENHUM modo aciona esteira ou servos.
const bool HABILITAR_DIAGNOSTICO_SENSORES = false;
const int PINO_TRIG = 25;
const int PINO_ECHO = 34;     // Adequar sinal de 5 V antes de conectar.
const int PINO_TCS_S0 = 18;
const int PINO_TCS_S1 = 19;
const int PINO_TCS_S2 = 21;
const int PINO_TCS_S3 = 22;
const int PINO_TCS_OUT = 35;  // Conferir e adequar tensao do modulo.
const unsigned long TIMEOUT_ECHO_US = 30000;
const unsigned long TIMEOUT_COR_US = 50000;

// Os comandos imitam eventos para validar a ordem de operacao com o usuario.
enum class Estado {
  EsperandoObjeto,
  Transportando,
  EsperandoCor,
  Separando,
  Parado
};

Estado estado = Estado::EsperandoObjeto;
String linha;
bool linhaExcedida = false;
const size_t TAMANHO_MAXIMO_LINHA = 64;

const char *nomeEstado() {
  switch (estado) {
    case Estado::EsperandoObjeto: return "ESPERANDO_OBJETO";
    case Estado::Transportando: return "TRANSPORTANDO (simulado)";
    case Estado::EsperandoCor: return "ESPERANDO_COR";
    case Estado::Separando: return "SEPARANDO (simulado)";
    case Estado::Parado: return "PARADO";
  }
  return "DESCONHECIDO";
}

void mostrarEstado() {
  Serial.print("Estado: ");
  Serial.println(nomeEstado());
}

void ajuda() {
  Serial.println("SIMULACAO - nenhuma saida fisica sera acionada.");
  Serial.println("OBJETO : simula deteccao na entrada");
  Serial.println("CHEGOU : simula chegada ao fim da esteira");
  Serial.println("COR nome : informa cor reconhecida (ex.: COR VERMELHO)");
  Serial.println("FIM : simula fim da separacao");
  Serial.println("PARAR : interrompe o fluxo simulado");
  Serial.println("RESET : retorna ao estado inicial simulado");
  Serial.println("ESTADO / AJUDA : mostra estado / comandos");
  Serial.println("DISTANCIA / CORES : diagnostico real sob demanda, se habilitado");
  mostrarEstado();
}

void medirDistancia() {
  if (!HABILITAR_DIAGNOSTICO_SENSORES) {
    Serial.println("Diagnostico desabilitado. Confira a montagem antes de habilitar no codigo.");
    return;
  }
  digitalWrite(PINO_TRIG, LOW);
  delayMicroseconds(2);
  digitalWrite(PINO_TRIG, HIGH);
  delayMicroseconds(10);
  digitalWrite(PINO_TRIG, LOW);
  const unsigned long duracao = pulseIn(PINO_ECHO, HIGH, TIMEOUT_ECHO_US);
  if (duracao == 0) {
    Serial.println("HC-SR04: sem eco no tempo limite; distancia desconhecida.");
    return;
  }
  Serial.printf("HC-SR04: distancia aproximada %.1f cm (calibracao pendente)\n", duracao * 0.0343f / 2);
}

void medirCanal(const char *nome, int s2, int s3) {
  digitalWrite(PINO_TCS_S2, s2);
  digitalWrite(PINO_TCS_S3, s3);
  delay(5);
  const unsigned long pulso = pulseIn(PINO_TCS_OUT, HIGH, TIMEOUT_COR_US);
  if (pulso == 0) {
    Serial.printf("%s: sem pulso dentro do tempo limite\n", nome);
  } else {
    Serial.printf("%s: pulso HIGH %lu us (valor bruto)\n", nome, pulso);
  }
}

void medirCores() {
  if (!HABILITAR_DIAGNOSTICO_SENSORES) {
    Serial.println("Diagnostico desabilitado. Confira a montagem antes de habilitar no codigo.");
    return;
  }
  Serial.println("TCS3200: medidas brutas; nao classificam a cor.");
  medirCanal("Vermelho", LOW, LOW);
  medirCanal("Verde", HIGH, HIGH);
  medirCanal("Azul", LOW, HIGH);
}

void executarComando(String comando) {
  comando.trim();
  comando.toUpperCase();
  if (comando.length() == 0) return;

  if (comando == "DISTANCIA") {
    medirDistancia();
    return;
  }
  if (comando == "CORES") {
    medirCores();
    return;
  }

  if (comando == "AJUDA") {
    ajuda();
  } else if (comando == "ESTADO") {
    mostrarEstado();
  } else if (comando == "PARAR") {
    estado = Estado::Parado;
    Serial.println("Fluxo simulado interrompido; nao controla energia fisica.");
    mostrarEstado();
  } else if (comando == "RESET") {
    estado = Estado::EsperandoObjeto;
    Serial.println("Fluxo simulado reiniciado.");
    mostrarEstado();
  } else if (comando == "OBJETO" && estado == Estado::EsperandoObjeto) {
    estado = Estado::Transportando;
    Serial.println("Objeto detectado: esteira LIGARIA (simulacao).");
    mostrarEstado();
  } else if (comando == "CHEGOU" && estado == Estado::Transportando) {
    estado = Estado::EsperandoCor;
    Serial.println("Objeto chegou: esteira PARARIA (simulacao). Aguardando cor.");
    mostrarEstado();
  } else if (comando.startsWith("COR ") && estado == Estado::EsperandoCor) {
    String cor = comando.substring(4);
    cor.trim();
    if (cor != "VERMELHO" && cor != "VERDE" && cor != "AZUL") {
      Serial.println("Cor invalida. Use VERMELHO, VERDE ou AZUL.");
      return;
    }
    estado = Estado::Separando;
    Serial.print("Cor informada: ");
    Serial.println(cor);
    Serial.println("Separacao simulada; nao ha destino nem movimento configurado.");
    mostrarEstado();
  } else if (comando == "FIM" && estado == Estado::Separando) {
    estado = Estado::EsperandoObjeto;
    Serial.println("Separacao simulada encerrada.");
    mostrarEstado();
  } else {
    Serial.println("Comando invalido para este estado. Use AJUDA ou ESTADO.");
    mostrarEstado();
  }
}

void setup() {
  Serial.begin(115200);
  if (HABILITAR_DIAGNOSTICO_SENSORES) {
    pinMode(PINO_TRIG, OUTPUT);
    digitalWrite(PINO_TRIG, LOW);
    pinMode(PINO_ECHO, INPUT);
    pinMode(PINO_TCS_S0, OUTPUT);
    pinMode(PINO_TCS_S1, OUTPUT);
    pinMode(PINO_TCS_S2, OUTPUT);
    pinMode(PINO_TCS_S3, OUTPUT);
    pinMode(PINO_TCS_OUT, INPUT);
    // Frequencia de saida em 20% segundo datasheet TCS3200.
    digitalWrite(PINO_TCS_S0, HIGH);
    digitalWrite(PINO_TCS_S1, LOW);
  }
  Serial.println();
  ajuda();
}

void loop() {
  while (Serial.available()) {
    const char c = static_cast<char>(Serial.read());
    if (c == '\r') continue;
    if (c == '\n') {
      if (linhaExcedida) {
        Serial.println("Comando muito longo; descartado.");
      } else {
        executarComando(linha);
      }
      linha = "";
      linhaExcedida = false;
    } else if (!linhaExcedida) {
      if (linha.length() < TAMANHO_MAXIMO_LINHA) {
        linha += c;
      } else {
        linhaExcedida = true;
      }
    }
  }
}
