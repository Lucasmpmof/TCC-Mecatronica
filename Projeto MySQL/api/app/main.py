from pathlib import Path
from typing import Optional

from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import FileResponse
from pydantic import BaseModel, Field

from .config import settings
from .database import get_connection, init_database
from .firebase_bridge import enviar_leitura_para_firebase, firebase_status


BASE_DIR = Path(__file__).resolve().parents[1]
WEB_INDEX = BASE_DIR.parent / "web" / "index.html"

app = FastAPI(title="Projeto MySQL API", version="0.1.0")

origins = ["*"] if settings.cors_origins == "*" else [
    origin.strip() for origin in settings.cors_origins.split(",") if origin.strip()
]

app.add_middleware(
    CORSMiddleware,
    allow_origins=origins,
    allow_credentials=False,
    allow_methods=["*"],
    allow_headers=["*"],
)


class LeituraIn(BaseModel):
    dispositivo_id: str = Field(..., min_length=1, max_length=80)
    temperatura: Optional[float] = None
    umidade: Optional[float] = None
    valor: Optional[float] = None
    estado: Optional[str] = Field(default=None, max_length=120)
    origem: str = Field(default="api", max_length=40)


class ComandoIn(BaseModel):
    dispositivo_id: str = Field(..., min_length=1, max_length=80)
    atuador: str = Field(..., min_length=1, max_length=80)
    estado: str = Field(..., min_length=1, max_length=80)


@app.on_event("startup")
def startup():
    init_database()


@app.get("/")
def root():
    return {
        "status": "online",
        "banco": settings.mysql_database,
        "docs": "/docs",
        "site": "/site",
    }


@app.get("/site")
def site():
    return FileResponse(WEB_INDEX)


@app.get("/health")
def health():
    with get_connection() as connection:
        cursor = connection.cursor(dictionary=True)
        try:
            cursor.execute("SELECT VERSION() AS mysql_version")
            row = cursor.fetchone()
        finally:
            cursor.close()

    return {"ok": True, "mysql": row["mysql_version"], "firebase": firebase_status()}


@app.post("/leituras", status_code=201)
def criar_leitura(leitura: LeituraIn):
    with get_connection() as connection:
        cursor = connection.cursor()
        try:
            cursor.execute(
                """
                INSERT INTO leituras
                    (dispositivo_id, temperatura, umidade, valor, estado, origem)
                VALUES
                    (%s, %s, %s, %s, %s, %s)
                """,
                (
                    leitura.dispositivo_id,
                    leitura.temperatura,
                    leitura.umidade,
                    leitura.valor,
                    leitura.estado,
                    leitura.origem,
                ),
            )
            leitura_id = cursor.lastrowid
        finally:
            cursor.close()

    firebase_result = enviar_leitura_para_firebase(leitura.model_dump())
    return {"id": leitura_id, "salvo_mysql": True, "firebase": firebase_result}


@app.get("/leituras")
def listar_leituras(limit: int = 20):
    limit = max(1, min(limit, 100))

    with get_connection() as connection:
        cursor = connection.cursor(dictionary=True)
        try:
            cursor.execute(
                """
                SELECT id, dispositivo_id, temperatura, umidade, valor, estado, origem, criado_em
                FROM leituras
                ORDER BY criado_em DESC
                LIMIT %s
                """,
                (limit,),
            )
            rows = cursor.fetchall()
        finally:
            cursor.close()

    return rows


@app.post("/comandos", status_code=201)
def criar_comando(comando: ComandoIn):
    with get_connection() as connection:
        cursor = connection.cursor()
        try:
            cursor.execute(
                """
                INSERT INTO comandos (dispositivo_id, atuador, estado)
                VALUES (%s, %s, %s)
                """,
                (comando.dispositivo_id, comando.atuador, comando.estado),
            )
            comando_id = cursor.lastrowid
        finally:
            cursor.close()

    return {"id": comando_id, "pendente": True}


@app.get("/esp32/{dispositivo_id}/comando")
def buscar_comando(dispositivo_id: str):
    with get_connection() as connection:
        cursor = connection.cursor(dictionary=True)
        try:
            cursor.execute(
                """
                SELECT id, atuador, estado
                FROM comandos
                WHERE dispositivo_id = %s AND enviado = FALSE
                ORDER BY criado_em ASC
                LIMIT 1
                """,
                (dispositivo_id,),
            )
            comando = cursor.fetchone()

            if comando:
                cursor.execute(
                    """
                    UPDATE comandos
                    SET enviado = TRUE, enviado_em = CURRENT_TIMESTAMP
                    WHERE id = %s
                    """,
                    (comando["id"],),
                )
        finally:
            cursor.close()

    if not comando:
        return {"pendente": False}

    return {"pendente": True, **comando}


@app.get("/firebase/status")
def status_firebase():
    return firebase_status()


@app.get("/aula")
def aula():
    return {
        "mensagem": "Estou aprendendo MySQL com Python",
        "proximo_passo": "conectar site e ESP32",
    }


@app.get("/total-leituras")
def total_leituras():
    with get_connection() as connection:
        cursor = connection.cursor(dictionary=True)
        try:
            cursor.execute("SELECT COUNT(*) AS total FROM leituras")
            row = cursor.fetchone()
        finally:
            cursor.close()

    return row
