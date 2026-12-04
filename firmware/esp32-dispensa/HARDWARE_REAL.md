# Comissionamento do hardware real

Use estas orientacoes ao preparar a dispensa fisica. A integracao entre o site
S.A.R.A. e a fila Firebase ainda esta pendente; o guia nao afirma que o sistema
foi validado de ponta a ponta.

## Alimentacao dos servos

- Use uma fonte externa regulada de 5 V, dimensionada para a corrente de pico
  de todos os servos; nao alimente os servos pelo pino 5 V/USB do ESP32.
- Una o GND da fonte externa ao GND do ESP32. Sem esse terra comum, o sinal PWM
  nao tera referencia confiavel.
- Instale capacitancia proxima aos servos e protecao adequada na alimentacao
  para reduzir quedas de tensao e reinicializacoes do ESP32.
- Energize e ajuste um servo por vez antes de ligar os tres simultaneamente.

## Conexoes atuais: ESP32 dedicado a dispensa

- Servo 1: GPIO 13
- Servo 2: GPIO 27
- Servo 3: GPIO 14

Os tres pinos sao apenas sinais PWM; a alimentacao vem da fonte externa. O
outro ESP32 controla a esteira e o braco com seu proprio firmware. Antes de
fixar o chicote, confira o pinout da placa ESP32 usada na montagem.

## Sequencia de comissionamento

1. Configure uma credencial Firebase real em `FIREBASE_AUTH` e as mesmas
   regras no Firebase RTDB.
2. Calibre os angulos e tempos de cada linha de `CONFIG_SERVOS` sem produto
   carregado. O sinal de repouso e enviado assim que a placa inicia: comece com
   o servo solto, sem mecanismo acoplado.
3. Com a area livre e sob supervisao, acione um pedido controlado de quantidade
   1 pela fila Firebase e confirme o movimento de cada compartimento.
4. Confira o estado atualizado no Firebase. O firmware ainda nao sincroniza
   esse estado com o MySQL do site.
5. Defina como interromper a alimentacao e recuperar manualmente um pedido
   interrompido. Sem sensor de queda, o estado remoto nao confirma a entrega.

## Limites atuais

O firmware permite quantidade ate 99 porque esse e o limite da API. Antes da
montagem, reduza esse limite para a capacidade mecanica do dispensador e valide
o comportamento com estoque real.
