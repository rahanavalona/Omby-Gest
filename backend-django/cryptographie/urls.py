from django.urls import path
from .views import crypto_api

urlpatterns = [
    path("crypto/", crypto_api, name="crypto-api"),
]
