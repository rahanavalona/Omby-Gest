import base64

from django.test import SimpleTestCase, override_settings
from rest_framework.test import APIClient


TEST_TOKEN = "token-interne-pour-tests"
TEST_KEY = "11" * 32


@override_settings(
    DJANGO_INTERNAL_API_TOKEN=TEST_TOKEN,
    OMBY_AES256_KEY=TEST_KEY,
)
class CryptoAPITests(SimpleTestCase):

    def setUp(self):
        self.client = APIClient()

    def post_crypto(self, data, authenticated=True):
        headers = {}
        if authenticated:
            headers["HTTP_X_INTERNAL_TOKEN"] = TEST_TOKEN

        return self.client.post(
            "/api/crypto/",
            data,
            format="json",
            **headers
        )

    def test_rejects_request_without_internal_token(self):
        response = self.post_crypto({
            "algorithm": "aes256",
            "action": "encrypt",
            "text": "Bonjour Omby-Gest",
        }, authenticated=False)

        self.assertEqual(response.status_code, 403)

    def test_aes256_encrypt_and_decrypt(self):
        original = "Bonjour Omby-Gest ! Données sensibles."

        encrypted = self.post_crypto({
            "algorithm": "aes256",
            "action": "encrypt",
            "text": original,
        })

        self.assertEqual(encrypted.status_code, 200)

        ciphertext = encrypted.json()["result"]
        self.assertNotEqual(ciphertext, original)

        decrypted = self.post_crypto({
            "algorithm": "aes256",
            "action": "decrypt",
            "text": ciphertext,
        })

        self.assertEqual(decrypted.status_code, 200)
        self.assertEqual(decrypted.json()["result"], original)

    def test_rejects_tampered_ciphertext(self):
        encrypted = self.post_crypto({
            "algorithm": "aes256",
            "action": "encrypt",
            "text": "Texte à protéger",
        })

        payload = bytearray(
            base64.b64decode(encrypted.json()["result"])
        )
        payload[-1] ^= 1
        tampered = base64.b64encode(payload).decode("ascii")

        response = self.post_crypto({
            "algorithm": "aes256",
            "action": "decrypt",
            "text": tampered,
        })

        self.assertEqual(response.status_code, 400)

    def test_rejects_other_algorithms(self):
        response = self.post_crypto({
            "algorithm": "xor",
            "action": "encrypt",
            "text": "Bonjour",
        })

        self.assertEqual(response.status_code, 400)
