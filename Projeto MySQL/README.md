# Projeto MySQL

Projeto de estudo para integrar:

- MySQL local
- API em Python com FastAPI
- Site simples em HTML, CSS e JavaScript
- ESP32 com PlatformIO
- Simulacao no Wokwi
- Preparacao para Firebase

## Onde codar

- API Python: `api/app/main.py`
- Banco MySQL: `api/app/database.py`
- Configuracoes locais: `api/.env`
- Site de teste: `web/index.html`
- Codigo do ESP32: `esp32/src/main.cpp`
- Simulacao Wokwi: `esp32/diagram.json`
- Configuracao PlatformIO: `esp32/platformio.ini`

## Rodar a API

```powershell
cd "Projeto MySQL\api"
python -m venv .venv
.\.venv\Scripts\python -m pip install -r requirements.txt
.\.venv\Scripts\python -m uvicorn app.main:app --reload --host 127.0.0.1 --port 8000
```

Depois acesse:

- API: http://127.0.0.1:8000
- Docs: http://127.0.0.1:8000/docs
- Site: http://127.0.0.1:8000/site

## Banco usado

- Host: `127.0.0.1`
- Porta: `3306`
- Banco: `tcc_testes`
- Usuario: `tcc_api`

## ESP32

O ESP32 envia leituras para:

```text
POST /leituras
```

E busca comandos pendentes em:

```text
GET /esp32/{dispositivo_id}/comando
```

No Wokwi, `127.0.0.1` nao aponta para seu computador. Para simular usando a API local, voce vai precisar trocar `API_BASE_URL` no `esp32/src/main.cpp` por um endereco acessivel, como o IP do seu computador na rede ou uma URL publica temporaria.
