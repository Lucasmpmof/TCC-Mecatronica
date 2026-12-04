# Divisao do TCC entre dois ESP32

O projeto prevê dois ESP32 Dev Module clássicos, com um programa diferente em
cada placa. No Git atual, somente o firmware da dispensa está disponível. A
numeração 1 e 2 abaixo identifica a função prevista; anote qual porta USB
corresponde a cada placa antes de gravar.

## ESP32 1 — esteira e braco

- Fluxo pretendido: detectar objeto, movimentar a esteira, reconhecer sua
  chegada ao sensor de cor, identificar a cor e executar o movimento do braco.
- O firmware final desta placa ainda não está versionado. A versão disponível
  era apenas simulação e diagnóstico, por isso foi retirada da versão final.
- Sensores informados: HC-SR04 apontado para o objeto que se aproxima e TCS3200
  para identificar vermelho, verde e azul. O motor sera controlado por ponte H.
  Antes de automatizar faltam o modelo do motor e da ponte H, as distancias de
  deteccao e parada, a calibracao de cores e as trajetorias para cada destino.

## ESP32 2 — pedidos e dispensa

- Abra [`../../firmware/esp32-dispensa/`](../../firmware/esp32-dispensa/)
  no PlatformIO para gravar a segunda placa. Este firmware consulta a fila
  Firebase `/fila` e aciona tres SG90 da dispensa.
- Os sinais dos SG90 sao GPIO 13, GPIO 27 e GPIO 14, respectivamente. Configure
  rede e credencial Firebase no firmware e calibre cada servo conforme o README
  dessa pasta. Os angulos atuais nao foram validados no mecanismo real.
- Os pinos podem ter os mesmos numeros usados na primeira placa porque sao
  placas diferentes. Os programas nao devem disputar a mesma fila: somente o
  ESP32 da dispensa consome os pedidos.
- O site S.A.R.A. atual ainda nao publica pedidos na fila `/fila`; a ponte entre
  a API Laravel e esse firmware precisa ser implementada. Sem sensor de queda,
  status concluido indica fim dos comandos, nao confirma que o objeto caiu.

## Alimentacao e comissionamento

Os sinais dos servos saem dos ESP32; a alimentacao dos servos e do motor deve
vir de fonte externa regulada, adequada a tensao e a corrente de cada modelo.
Conecte o GND dos circuitos que compartilham sinais e confira polaridade e
pinagem antes de ligar. Nao ligue motor nem alimentacao dos servos diretamente
a um GPIO. Na primeira energização, ajuste cada servo sem mecanismo e sem carga.

O sistema completo ainda nao esta integrado de ponta a ponta. Falta concluir o
firmware físico da placa 1 e a ponte Firebase entre o site e a fila da placa 2.
