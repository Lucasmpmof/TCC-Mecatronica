# ESP32: entrega automatizada via Firebase RTDB

Esta pasta esta pronta para abrir como projeto PlatformIO.

Este e o **firmware da dispensa**, separado do controle da esteira e do braco.

## Arquivos principais

- `src/main.cpp`: codigo do ESP32
- `platformio.ini`: placa, framework e bibliotecas
- `diagram.json`: circuito da simulacao Wokwi
- `wokwi.toml`: liga o Wokwi ao build do PlatformIO

## Papel no TCC

Este firmware deve ser gravado no ESP32 dedicado a dispensa e aos tres SG90.
O segundo ESP32, dedicado a esteira, sensores e braco de quatro servos, usa
outro firmware: nao grave este programa naquela placa. Os mesmos numeros de
GPIO podem ser usados em placas diferentes. Nao ha comunicacao direta entre
as placas neste firmware.

O ESP32 da dispensa consulta a fila `/fila` no Firebase RTDB, seleciona o pedido
pendente mais antigo e aciona o servo associado ao produto. A integração atual
do site S.A.R.A. ainda não publica nessa fila; até a ponte Firebase ser
implementada, este firmware não está conectado de ponta a ponta ao site.

## O que o firmware faz

1. Conecta ao Wi-Fi.
2. Lê `/fila` no Firebase RTDB no intervalo configurado.
3. Seleciona um pedido com estado `aguardando`, `novo` ou
   `enviado_firebase`.
4. Marca o pedido como `executando`.
5. Aciona o servo informado, repetindo o movimento pela `quantidade` pedida.
6. Atualiza o estado para `concluido` ou `erro`.

Os pinos configurados atualmente sao: servo 1 no GPIO 13, servo 2 no GPIO 27
e servo 3 no GPIO 14.

## Calibracao dos tres servos da dispensa

Em `src/main.cpp`, cada linha de `CONFIG_SERVOS` corresponde, na ordem, ao
compartimento 1, 2 e 3. Os valores sao angulo de repouso, angulo de acionamento,
tempo acionado em milissegundos e tempo de retorno em milissegundos. Os valores
iniciais `0, 90, 700, 700` preservam o comportamento anterior; nao representam
posicoes calibradas. Teste cada SG90 sem mecanismo preso ao eixo antes de definir
os limites fisicos seguros. Ao iniciar, o firmware ja envia o angulo de repouso.

`QUANTIDADE_MAXIMA_POR_PEDIDO` limita a quantidade aceita: valores inferiores
a 1 ou acima do limite sao recusados antes de movimentar o servo. O padrao de
99 preserva o limite da API e nao garante capacidade fisica: reduza-o para a
capacidade e o funcionamento efetivos da dispensa. Sem sensores, a conclusao
apenas informa que os comandos foram enviados, nao confirma a queda do produto.

## Configuracao e testes

No inicio de `src/main.cpp`, configure `WIFI_SSID`, `WIFI_PASSWORD`,
`FIREBASE_DATABASE_URL` e, quando a regra exigir, `FIREBASE_AUTH`.

Com as regras atuais, `FIREBASE_AUTH` e obrigatorio. O firmware bloqueia a
leitura da fila quando esse valor esta vazio ou ainda e um texto de exemplo.
Ele tambem salva localmente o estado do pedido antes de movimentar o servo.
Se o estado local tiver sido gravado, apos reiniciar tenta confirmar uma
entrega concluida ou marcar uma execucao interrompida como erro. Uma queda
entre a marcacao remota como `executando` e a gravacao local pode deixar o
pedido preso nesse estado; nesses casos, confira fisicamente antes de intervir.
A reserva da fila nao e atomica: use apenas um ESP32 consumidor desta fila.

Para executar apenas a demonstracao local no Wokwi, defina:

```cpp
const bool USAR_FIREBASE = false;
```

Nesse modo, o firmware usa pedidos simulados e continua validando a logica dos
servos. O Wokwi nao enxerga `127.0.0.1` do computador; se for testar uma API
local em outro experimento, use um endereco que possa ser acessado pela
simulacao.

Para a preparacao do hardware real, consulte
[`HARDWARE_REAL.md`](HARDWARE_REAL.md).
