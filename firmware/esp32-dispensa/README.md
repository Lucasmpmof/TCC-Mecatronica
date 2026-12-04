# Firmware do ESP32 da dispensa

Este projeto PlatformIO controla os três SG90 da dispensa e consome pedidos da fila Firebase `/fila`.

## Arquivos

- `src/main.cpp`: controle dos servos, leitura da fila e atualização de estado.
- `platformio.ini`: placa e bibliotecas usadas no firmware.
- [`HARDWARE_REAL.md`](HARDWARE_REAL.md): alimentação, ligações e comissionamento.

## Pinos

- SG90 do compartimento 1: GPIO 13.
- SG90 do compartimento 2: GPIO 27.
- SG90 do compartimento 3: GPIO 14.

## Configuração

Antes de gravar o programa, configure localmente `WIFI_SSID`, `WIFI_PASSWORD`, `FIREBASE_DATABASE_URL` e `FIREBASE_AUTH` no início de `src/main.cpp`. Os valores atuais são marcadores vazios/de exemplo; o firmware não processa pedidos sem uma credencial Firebase válida. Não grave credenciais reais no Git.

A reserva da fila Firebase não é atômica: use somente um ESP32 como consumidor. O site S.A.R.A. atual ainda não publica na fila `/fila`; falta implementar essa ponte para que pedidos do site acionem esta dispensa.

## Calibração mecânica

Cada linha de `CONFIG_SERVOS` define os ângulos de repouso e acionamento e os tempos de movimento de um compartimento. Os valores `0, 90, 700, 700` são provisórios, não calibração final. Ajuste-os ao mecanismo real conforme [`HARDWARE_REAL.md`](HARDWARE_REAL.md). Sem sensor de queda, o estado `concluido` confirma apenas o envio dos comandos, não a queda do produto.
