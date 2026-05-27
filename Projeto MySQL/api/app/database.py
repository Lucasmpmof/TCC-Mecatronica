from contextlib import contextmanager

import mysql.connector
from mysql.connector.pooling import MySQLConnectionPool

from .config import settings


pool = MySQLConnectionPool(
    pool_name="projeto_mysql_pool",
    pool_size=5,
    host=settings.mysql_host,
    port=settings.mysql_port,
    database=settings.mysql_database,
    user=settings.mysql_user,
    password=settings.mysql_password,
    autocommit=False,
)


@contextmanager
def get_connection():
    connection = pool.get_connection()
    try:
        yield connection
        connection.commit()
    except Exception:
        connection.rollback()
        raise
    finally:
        connection.close()


def init_database():
    statements = [
        """
        CREATE TABLE IF NOT EXISTS leituras (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            dispositivo_id VARCHAR(80) NOT NULL,
            temperatura DECIMAL(6,2) NULL,
            umidade DECIMAL(6,2) NULL,
            valor DECIMAL(10,2) NULL,
            estado VARCHAR(120) NULL,
            origem VARCHAR(40) NOT NULL DEFAULT 'api',
            criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_leituras_dispositivo_criado (dispositivo_id, criado_em)
        )
        """,
        """
        CREATE TABLE IF NOT EXISTS comandos (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            dispositivo_id VARCHAR(80) NOT NULL,
            atuador VARCHAR(80) NOT NULL,
            estado VARCHAR(80) NOT NULL,
            enviado BOOLEAN NOT NULL DEFAULT FALSE,
            criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            enviado_em TIMESTAMP NULL,
            INDEX idx_comandos_pendentes (dispositivo_id, enviado, criado_em)
        )
        """,
    ]

    with get_connection() as connection:
        cursor = connection.cursor()
        try:
            for statement in statements:
                cursor.execute(statement)
            cursor.execute(
                """
                SELECT COUNT(*) AS existe
                FROM information_schema.COLUMNS
                WHERE TABLE_SCHEMA = %s
                  AND TABLE_NAME = 'leituras'
                  AND COLUMN_NAME = 'origem'
                """,
                (settings.mysql_database,),
            )
            origem_existe = cursor.fetchone()[0] > 0
            if not origem_existe:
                cursor.execute(
                    """
                    ALTER TABLE leituras
                    ADD COLUMN origem VARCHAR(40) NOT NULL DEFAULT 'api'
                    AFTER estado
                    """
                )
        finally:
            cursor.close()
