# ESP32 PlatformIO e Wokwi

Esta pasta esta pronta para abrir como projeto PlatformIO.

## Arquivos principais

- `src/main.cpp`: codigo do ESP32
- `platformio.ini`: placa, framework e bibliotecas
- `diagram.json`: circuito da simulacao Wokwi
- `wokwi.toml`: liga o Wokwi ao build do PlatformIO

## O que o codigo faz

1. Conecta no WiFi.
2. Le temperatura e umidade do DHT22.
3. Envia JSON para a API em `POST /leituras`.
4. Busca comando em `GET /esp32/esp32-01/comando`.
5. Liga/desliga o LED quando receber comando para o atuador `led`.

## Importante sobre URL

No hardware real, troque `API_BASE_URL` em `src/main.cpp` para o IP do seu computador:

```cpp
const char *API_BASE_URL = "http://192.168.0.10:8000";
```

No Wokwi, `127.0.0.1` nao e o seu PC. Para testar com a API local, voce vai precisar de um endereco acessivel pela simulacao.
