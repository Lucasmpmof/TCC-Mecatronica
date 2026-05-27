# API de testes TCC

API local em Python/FastAPI para testar integracao entre site, ESP32, automacoes e MySQL.

## Banco configurado

- Host: `127.0.0.1`
- Porta: `3306`
- Banco: `tcc_testes`
- Usuario da API: `tcc_api`

Crie um arquivo `.env` a partir de `.env.example` e preencha a senha local.

## Rodar

```powershell
cd api
python -m venv .venv
.\.venv\Scripts\python -m pip install -r requirements.txt
.\.venv\Scripts\python -m uvicorn app.main:app --reload --host 127.0.0.1 --port 8000
```

Depois abra:

- API: http://127.0.0.1:8000
- Docs: http://127.0.0.1:8000/docs
- Pagina de teste: `public/index.html`

## ESP32

O ESP32 pode enviar leituras com `POST /leituras` e buscar comandos pendentes com `GET /esp32/{dispositivo_id}/comando`.
