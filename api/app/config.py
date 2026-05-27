import os
from dataclasses import dataclass

from dotenv import load_dotenv


load_dotenv()


@dataclass(frozen=True)
class Settings:
    mysql_host: str = os.getenv("MYSQL_HOST", "127.0.0.1")
    mysql_port: int = int(os.getenv("MYSQL_PORT", "3306"))
    mysql_database: str = os.getenv("MYSQL_DATABASE", "tcc_testes")
    mysql_user: str = os.getenv("MYSQL_USER", "tcc_api")
    mysql_password: str = os.getenv("MYSQL_PASSWORD", "")
    cors_origins: str = os.getenv("CORS_ORIGINS", "*")


settings = Settings()
