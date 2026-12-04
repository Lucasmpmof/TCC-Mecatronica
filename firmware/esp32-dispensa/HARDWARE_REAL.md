# Preparacao para o hardware real

Este guia e a proxima etapa apos validar o pedido de ponta a ponta no Firebase
e no Wokwi. Ele nao substitui a calibracao do mecanismo fisico.

## Alimentacao dos servos

- Use uma fonte externa regulada de 5 V, dimensionada para a corrente de pico
  de todos os servos; nao alimente os servos pelo pino 5 V/USB do ESP32.
- Una o GND da fonte externa ao GND do ESP32. Sem esse terra comum, o sinal PWM
  nao tera referencia confiavel.
- Instale capacitancia proxima aos servos e protecao adequada na alimentacao
  para reduzir quedas de tensao e reinicializacoes do ESP32.
- Teste um servo por vez antes de ligar os tres simultaneamente.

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
3. Teste cada servo com um pedido simulado de quantidade 1.
4. Teste um pedido real pela fila Firebase e confirme o status no MySQL.
5. Simule queda de Wi-Fi e reinicializacao durante uma entrega, conferindo o
   estado remoto e o movimento real. Uma queda entre o estado remoto e o
   registro local pode deixar o pedido em `executando`, exigindo verificacao
   manual. Nao suponha que o status comprove a queda de um produto.
6. Defina um procedimento de parada de emergencia e supervisao manual durante
   a demonstracao.

## Limites atuais

O firmware permite quantidade ate 99 porque esse e o limite da API. Antes da
montagem, reduza esse limite para a capacidade mecanica do dispensador e valide
o comportamento com estoque real.
