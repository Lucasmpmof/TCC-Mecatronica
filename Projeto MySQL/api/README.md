# API Python

Esta pasta e a ponte entre site, ESP32, Firebase e MySQL.

## Arquivos principais

- `app/main.py`: rotas da API
- `app/database.py`: conexao e tabelas do MySQL
- `app/firebase_bridge.py`: local para estudar integracao com Firebase
- `.env`: configuracoes locais com senha e banco
- `requirements.txt`: bibliotecas Python usadas

## Rodar

```powershell
.\.venv\Scripts\python -m uvicorn app.main:app --reload --host 127.0.0.1 --port 8000
```

## Rotas para estudar

- `GET /health`
- `GET /site`
- `POST /leituras`
- `GET /leituras`
- `POST /comandos`
- `GET /esp32/{dispositivo_id}/comando`
- `GET /firebase/status`
