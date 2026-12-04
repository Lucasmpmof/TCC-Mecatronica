# TCC de Mecatrônica

Este diretório reúne a documentação técnica final disponível. O site e as migrations MySQL estão em `../../src/`; o firmware versionado fica em `../../firmware/esp32-dispensa/`.

## Estado atual registrado

- **Site, API e MySQL:** aplicação Laravel deste repositório. O fluxo de pedidos e o contrato de eventos S.A.R.A. estão descritos em [`../sara-firebase-integration.md`](../sara-firebase-integration.md).
- **ESP32 da dispensa:** [`../../firmware/esp32-dispensa/`](../../firmware/esp32-dispensa/). O firmware consulta a fila Firebase `/fila` e comanda os três SG90. A publicação dos pedidos atuais do site nessa fila ainda não está implementada; calibração mecânica também está pendente.
- **ESP32 da esteira e do braço:** o firmware final ainda não está versionado. A única versão disponível era uma simulação/diagnóstico que não acionava a ponte H nem os servos, então foi retirada.
- **Integração IoT:** o site S.A.R.A. usa uma API Laravel para eventos do sensor e do mecanismo. Essa API ainda não está ligada à fila Firebase consumida pelo firmware da dispensa. Os ESP32 não se comunicam diretamente.

## Documentos

- [`ARQUITETURA_TCC.md`](ARQUITETURA_TCC.md): arquitetura e organização do sistema.
- [`GUIA_DOIS_ESP32.md`](GUIA_DOIS_ESP32.md): divisão atual de responsabilidades e cuidados de ligação.

Não há suítes de teste, sketches de bancada, simulações Wokwi, builds locais ou materiais de planejamento nesta versão. As cópias antigas do Laravel, a API FastAPI de estudo e os dumps SQL com registros locais também foram removidos.
