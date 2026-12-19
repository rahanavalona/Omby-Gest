
from rest_framework import viewsets

from .models import Vaccins, Vaccinations
from .serializers import VaccinSerializer, VaccinationSerializer

from config.permissions import (
    TenantServicePermission,
    TenantRolePermission,
)


# Rôles autorisés
ADMIN = {"ADMINISTRATEUR"}

RESPONSABLES = {"ADMINISTRATEUR", "RESPONSABLE"}

ENREGISTREURS = {"ADMINISTRATEUR", "RESPONSABLE", "AGENT"}


class VaccinViewSet(viewsets.ModelViewSet):
    """
    Gestion du catalogue commun des vaccins.

    Tous les membres autorisés peuvent consulter le catalogue.
    Seuls les administrateurs peuvent :
    - Ajouter un vaccin.
    - Modifier un vaccin.
    - Supprimer un vaccin.
    """

    queryset = Vaccins.objects.filter(
        actif=1
    ).order_by("nom")

    serializer_class = VaccinSerializer

    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    role_permissions = {
        "create": ADMIN,
        "update": ADMIN,
        "partial_update": ADMIN,
        "destroy": ADMIN,
    }


class VaccinationViewSet(viewsets.ModelViewSet):
    """
    Gestion des vaccinations propres à chaque exploitation.

    Les données sont isolées par exploitation.
    """

    queryset = Vaccinations.objects.select_related(
        "id_bovin",
        "id_vaccin",
        "id_user"
    ).all().order_by("-date_vaccination")

    serializer_class = VaccinationSerializer

    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    role_permissions = {
        "create": ENREGISTREURS,
        "update": RESPONSABLES,
        "partial_update": RESPONSABLES,
        "destroy": ADMIN,
    }

    def get_queryset(self):
        """
        Limite les vaccinations à l'exploitation active.
        """

        return super().get_queryset().filter(
            id_bovin__id_exploitation_id=self.request.tenant_exploitation_id
        )

    def perform_create(self, serializer):
        """
        Associe automatiquement la vaccination à l'utilisateur connecté.
        """

        serializer.save(
            id_user_id=self.request.tenant_user_id
        )
