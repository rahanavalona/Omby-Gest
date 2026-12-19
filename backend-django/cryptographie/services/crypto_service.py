import base64
import binascii
import os

from django.conf import settings
from cryptography.exceptions import InvalidTag
from cryptography.hazmat.primitives.ciphers.aead import AESGCM


MAX_TEXT_LENGTH = 10000


def get_aes256_key():
    key_hex = getattr(settings, "OMBY_AES256_KEY", "")

    if not key_hex:
        raise RuntimeError("La clé AES-256 n'est pas configurée.")

    try:
        key = bytes.fromhex(key_hex)
    except ValueError:
        raise RuntimeError("La clé AES-256 est mal configurée.") from None

    if len(key) != 32:
        raise RuntimeError("La clé AES-256 doit contenir exactement 32 octets.")

    return key


def aes256_encrypt(text):
    key = get_aes256_key()
    nonce = os.urandom(12)

    encrypted = AESGCM(key).encrypt(
        nonce,
        text.encode("utf-8"),
        None
    )

    # Le résultat contient le nonce suivi du texte chiffré et du tag.
    payload = nonce + encrypted

    return base64.b64encode(payload).decode("ascii")


def aes256_decrypt(encoded):
    key = get_aes256_key()

    if not isinstance(encoded, str):
        raise ValueError("Les données chiffrées doivent être une chaîne.")

    try:
        payload = base64.b64decode(encoded, validate=True)

        # 12 octets de nonce + au moins 16 octets de tag.
        if len(payload) < 28:
            raise ValueError

        nonce = payload[:12]
        encrypted = payload[12:]

        decrypted = AESGCM(key).decrypt(
            nonce,
            encrypted,
            None
        )

        return decrypted.decode("utf-8")

    except (ValueError, binascii.Error, InvalidTag, UnicodeDecodeError):
        raise ValueError(
            "Données chiffrées invalides ou altérées."
        ) from None


def execute_crypto(data):
    if not isinstance(data, dict):
        raise ValueError("Données de requête invalides.")

    algorithm = data.get("algorithm")
    action = data.get("action")
    text = data.get("text", "")

    if algorithm != "aes256":
        raise ValueError("Seul AES-256-GCM est autorisé.")

    if action not in ("encrypt", "decrypt"):
        raise ValueError("Action cryptographique invalide.")

    if not isinstance(text, str):
        raise ValueError("Le texte doit être une chaîne.")

    if len(text) > MAX_TEXT_LENGTH:
        raise ValueError("Le texte dépasse la limite de 10 000 caractères.")

    if action == "encrypt":
        result = aes256_encrypt(text)
    else:
        result = aes256_decrypt(text)

    return {
        "algorithm": "aes256",
        "action": action,
        "result": result,
    }
