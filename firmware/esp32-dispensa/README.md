# Firmware do ESP32 da dispensa

Este sketch, aberto na Arduino IDE ou no PlatformIO, controla os três SG90 da dispensa e consome pedidos da fila Firebase `/fila`.

## Arquivos

- `esp32-dispensa.ino`: controle dos servos, leitura da fila e atualização de estado; abra este arquivo na Arduino IDE.
- `platformio.ini`: placa e bibliotecas usadas no firmware.
- [`HARDWARE_REAL.md`](HARDWARE_REAL.md): alimentação, ligações e comissionamento.

## Pinos

- SG90 do compartimento 1: GPIO 13.
- SG90 do compartimento 2: GPIO 27.
- SG90 do compartimento 3: GPIO 14.

## Configuração

Antes de gravar o programa, copie `config.example.h` para `config.local.h` na pasta do sketch e configure nessa cópia `WIFI_SSID`, `WIFI_PASSWORD`, `FIREBASE_DATABASE_URL` e `FIREBASE_AUTH`. O arquivo local é ignorado pelo Git. Sem ele, o código usa os marcadores de exemplo e o firmware permanece bloqueado.

A reserva da fila Firebase não é atômica: use somente um ESP32 como consumidor. A ponte `php artisan sara:sincronizar-dispensa` precisa estar configurada e em execução no servidor. O firmware começa com `DISPENSA_COMISSIONADA = false`, sem ligar os servos; calibre e confira o mecanismo antes de habilitar.

## Calibração mecânica

Cada linha de `CONFIG_SERVOS` define os ângulos de repouso e acionamento e os tempos de movimento de um compartimento. Os valores `0, 90, 700, 700` são provisórios, não calibração final. Ajuste-os ao mecanismo real conforme [`HARDWARE_REAL.md`](HARDWARE_REAL.md). Sem sensor de queda, o estado `concluido` confirma apenas o envio dos comandos, não a queda do produto.
