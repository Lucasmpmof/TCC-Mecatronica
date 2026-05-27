from .config import settings


def firebase_status():
    return {
        "enabled": settings.firebase_enabled,
        "project_id": settings.firebase_project_id or None,
        "message": "Firebase ainda esta em modo de estudo/configuracao.",
    }


def enviar_leitura_para_firebase(leitura):
    # Quando voce tiver as credenciais do Firebase, este arquivo vira a ponte.
    # A API pode continuar salvando no MySQL e tambem espelhar dados no Firebase.
    if not settings.firebase_enabled:
        return {"sent": False, "reason": "Firebase desativado no .env"}

    return {"sent": False, "reason": "Implementacao Firebase pendente"}
