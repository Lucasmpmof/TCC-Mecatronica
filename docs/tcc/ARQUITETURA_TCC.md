# Arquitetura S.A.R.A.

## Triagem autônoma

O primeiro ESP32 lê o HC-SR04, controla a esteira por L298N e lê o TCS3200. Depois de parar o bloco, ele identifica vermelho, verde ou azul e movimenta três servos de 270° e o servo da garra de 180° para depositar o objeto no compartimento correspondente. A triagem não depende do site. [Configuração e calibração](../../firmware/esp32-triagem/README.md).

## Pedido e dispensa

O site Laravel registra o pedido no MySQL. Uma ponte em execução publica o pedido na fila Firebase. O segundo ESP32 lê a fila e aciona um dos três SG90 da dispensa; a ponte atualiza o painel com o estado recebido. [Configuração da integração](../sara-firebase-integration.md).

O sistema não usa motor de passo. A saída do bloco não é confirmada por sensor e não há controle confiável de estoque. Os dois firmwares exigem configuração e comissionamento antes da operação física. A montagem e o fluxo completo ainda precisam de validação real.
