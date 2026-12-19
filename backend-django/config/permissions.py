import secrets

from django.conf import settings
from rest_framework.permissions import BasePermission

from utilisateurs.models import Users, ExploitationUser
from exploitations.models import Exploitations


class InternalServicePermission(BasePermission):
    """Vérifie que la requête provient de Laravel."""

    message = "Accès API interne refusé."

    def has_permission(self, request, view):
        expected = getattr(settings, "DJANGO_INTERNAL_API_TOKEN", "")
        supplied = request.headers.get("X-Internal-Token", "")

        return bool(
            expected
            and supplied
            and secrets.compare_digest(expected, supplied)
        )


class TenantServicePermission(BasePermission):
    """Vérifie l'identité, l'exploitation et le rôle de l'utilisateur."""

    message = "Accès refusé à cette exploitation."

    def has_permission(self, request, view):
        # Vérifier le token interne.
        expected = getattr(settings, "DJANGO_INTERNAL_API_TOKEN", "")
        supplied = request.headers.get("X-Internal-Token", "")

        if not expected or not supplied:
            return False

        if not secrets.compare_digest(expected, supplied):
            return False

        # Vérifier les identifiants reçus.
        user_id = request.headers.get("X-User-Id", "")
        exploitation_id = request.headers.get("X-Exploitation-Id", "")

        if not user_id.isdigit() or not exploitation_id.isdigit():
            return False

        user_id = int(user_id)
        exploitation_id = int(exploitation_id)

        if user_id <= 0 or exploitation_id <= 0:
            return False

        # Vérifier que l'utilisateur existe et est actif.
        if not Users.objects.filter(
            id_user=user_id,
            actif=1
        ).exists():
            return False

        # Vérifier que l'exploitation est active.
        if not Exploitations.objects.filter(
            id_exploitation=exploitation_id,
            actif__gt=0
        ).exists():
            return False

        # Vérifier l'appartenance réelle et récupérer le rôle.
        attribution = ExploitationUser.objects.filter(
            id_user_id=user_id,
            id_exploitation_id=exploitation_id,
            role__in=[
                "ADMINISTRATEUR",
                "RESPONSABLE",
                "AGENT",
            ],
        ).first()

        if not attribution:
            return False

        # Enregistrer le contexte vérifié pour le ViewSet.
        request.tenant_user_id = user_id
        request.tenant_exploitation_id = exploitation_id
        request.tenant_role = attribution.role

        return True


class TenantRolePermission(BasePermission):
    """
    Autorise les consultations aux membres de l'exploitation.
    Pour les autres actions, exige une autorisation explicite.
    """

    message = "Votre rôle ne permet pas cette opération."

    SAFE_ACTIONS = {"list", "retrieve", "metadata"}

    def has_permission(self, request, view):
        role = getattr(request, "tenant_role", None)
        action = getattr(view, "action", None)

        rules = getattr(view, "role_permissions", {})

        # Les actions explicitement déclarées suivent leurs rôles.
        if action in rules:
            return role in rules[action]

        # Les actions de consultation sont accessibles aux membres autorisés.
        if action in self.SAFE_ACTIONS:
            return role in {
                "ADMINISTRATEUR",
                "RESPONSABLE",
                "AGENT",
            }

        # Toute autre opération est refusée par défaut.
        return False
