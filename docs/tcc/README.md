# TCC de Mecatrônica

Este diretório reúne a documentação geral do projeto. O site e o banco de dados usados pelo sistema estão no Laravel em `../../src/`; os dois firmwares ficam em `../../firmware/`.

## Estado atual registrado

- **Site, API e MySQL:** aplicação Laravel deste repositório. O fluxo de pedidos e o contrato de eventos S.A.R.A. estão descritos em [`../sara-firebase-integration.md`](../sara-firebase-integration.md).
- **ESP32 da dispensa:** [`../../firmware/esp32-dispensa/`](../../firmware/esp32-dispensa/). O firmware consulta a fila Firebase `/fila` e comanda os três SG90. A publicação dos pedidos atuais do site nessa fila ainda não está implementada; calibração mecânica também está pendente.
- **ESP32 da esteira e do braço:** [`../../firmware/esp32-esteira-braco/`](../../firmware/esp32-esteira-braco/). O modo padrão simula a sequência pelo Monitor Serial; o diagnóstico opcional lê HC-SR04 e TCS3200. Ainda não aciona a ponte H nem os servos e não está integrado ao site.
- **Integração IoT:** o site S.A.R.A. usa uma API Laravel para eventos do sensor e do mecanismo. Essa API ainda não está ligada à fila Firebase consumida pelo firmware da dispensa. Os ESP32 não se comunicam diretamente.

## Documentos

- [`ARQUITETURA_PROPOSTA_TCC.md`](ARQUITETURA_PROPOSTA_TCC.md): proposta de arquitetura e organização do sistema.
- [`GUIA_DOIS_ESP32.md`](GUIA_DOIS_ESP32.md): divisão atual de responsabilidades e cuidados de ligação.
- [`GUIA_APRENDIZADO_FIREBASE_ESP32.md`](GUIA_APRENDIZADO_FIREBASE_ESP32.md): roteiro de estudo do firmware da dispensa e da fila Firebase.
- [`PLANO_DE_TRABALHO_IOT.md`](PLANO_DE_TRABALHO_IOT.md): frentes e etapas previstas para concluir a integração.
- [`Fluxo_Sistema_Web_TCC.png`](Fluxo_Sistema_Web_TCC.png): diagrama do fluxo web/IoT.

Os sketches avulsos de bancada, pastas `Teste_*` e builds locais do PlatformIO foram excluídos desta publicação. As cópias antigas do Laravel, a API FastAPI de estudo e os dumps SQL com registros locais também foram removidos; a aplicação Laravel deste repositório e suas migrations são a base mantida.
