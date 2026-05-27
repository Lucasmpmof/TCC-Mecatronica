from pathlib import Path
from typing import Optional

from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import FileResponse
from pydantic import BaseModel, Field

from .config import settings
from .database import get_connection, init_database


app = FastAPI(title="API TCC Automacao", version="0.1.0")
BASE_DIR = Path(__file__).resolve().parents[1]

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


class ComandoIn(BaseModel):
    dispositivo_id: str = Field(..., min_length=1, max_length=80)
    atuador: str = Field(..., min_length=1, max_length=80)
    estado: str = Field(..., min_length=1, max_length=80)


@app.on_event("startup")
def startup():
    init_database()


@app.get("/")
def root():
    return {"status": "online", "banco": settings.mysql_database}


@app.get("/teste")
def pagina_teste():
    return FileResponse(BASE_DIR / "public" / "index.html")


@app.get("/health")
def health():
    with get_connection() as connection:
        cursor = connection.cursor(dictionary=True)
        try:
            cursor.execute("SELECT VERSION() AS mysql_version")
            row = cursor.fetchone()
        finally:
            cursor.close()

    return {"ok": True, "mysql": row["mysql_version"]}


@app.post("/leituras", status_code=201)
def criar_leitura(leitura: LeituraIn):
    with get_connection() as connection:
        cursor = connection.cursor()
        try:
            cursor.execute(
                """
                INSERT INTO leituras
                    (dispositivo_id, temperatura, umidade, valor, estado)
                VALUES
                    (%s, %s, %s, %s, %s)
                """,
                (
                    leitura.dispositivo_id,
                    leitura.temperatura,
                    leitura.umidade,
                    leitura.valor,
                    leitura.estado,
                ),
            )
            leitura_id = cursor.lastrowid
        finally:
            cursor.close()

    return {"id": leitura_id, "salvo": True}


@app.get("/leituras")
def listar_leituras(limit: int = 20):
    limit = max(1, min(limit, 100))

    with get_connection() as connection:
        cursor = connection.cursor(dictionary=True)
        try:
            cursor.execute(
                """
                SELECT id, dispositivo_id, temperatura, umidade, valor, estado, criado_em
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


@app.get("/esp32/exemplo")
def exemplo_esp32():
    raise HTTPException(
        status_code=501,
        detail="Use POST /leituras para enviar dados e GET /esp32/{id}/comando para buscar comandos.",
    )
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