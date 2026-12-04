# Divisao do TCC entre dois ESP32

O projeto usa dois ESP32 Dev Module classicos, com um programa diferente em
cada placa. A numeracao 1 e 2 abaixo identifica a funcao da placa; anote qual
porta USB corresponde a cada uma antes de gravar.

## ESP32 1 — esteira e braco

- Fluxo pretendido: detectar objeto, movimentar a esteira, reconhecer sua
  chegada ao sensor de cor, identificar a cor e executar o movimento do braco.
- O projeto [`../../firmware/esp32-esteira-braco/`](../../firmware/esp32-esteira-braco/)
  prepara a simulacao do fluxo e o diagnostico dos sensores. Ele ainda nao
  automatiza a esteira nem movimenta os servos reais.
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

## Alimentacao e testes

Os sinais dos servos saem dos ESP32; a alimentacao dos servos e do motor deve
vir de fonte externa regulada, adequada a tensao e a corrente de cada modelo.
Conecte o GND dos circuitos que compartilham sinais e confira polaridade e
pinagem antes de ligar. Nao ligue motor nem alimentacao dos servos diretamente
a um GPIO. Na primeira energizacao, teste cada servo sem mecanismo e sem carga.

O sistema completo ainda nao foi testado fisicamente nem integrado de ponta a
ponta. A placa 1 continua em simulacao/diagnostico; a ponte Firebase da placa 2
tambem esta pendente.
