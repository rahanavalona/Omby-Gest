from rest_framework import viewsets

from .models import Reproductions, Gestations, Velages
from .serializers import (
    ReproductionSerializer,
    GestationSerializer,
    VelageSerializer,
)
from config.permissions import (
    TenantServicePermission,
    TenantRolePermission,
)

ADMIN = {"ADMINISTRATEUR"}
RESPONSABLES = {"ADMINISTRATEUR", "RESPONSABLE"}
ENREGISTREURS = {"ADMINISTRATEUR", "RESPONSABLE", "AGENT"}


class ReproductionViewSet(viewsets.ModelViewSet):
    queryset = Reproductions.objects.select_related(
        "id_femelle",
        "id_male"
    ).all().order_by("-date_reproduction")

    serializer_class = ReproductionSerializer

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
        return super().get_queryset().filter(
            id_femelle__id_exploitation_id=
            self.request.tenant_exploitation_id
        )


class GestationViewSet(viewsets.ModelViewSet):
    queryset = Gestations.objects.select_related(
        "id_reproduction",
        "id_reproduction__id_femelle"
    ).all().order_by("-date_confirmation")

    serializer_class = GestationSerializer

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
        return super().get_queryset().filter(
            id_reproduction__id_femelle__id_exploitation_id=
            self.request.tenant_exploitation_id
        )


class VelageViewSet(viewsets.ModelViewSet):
    queryset = Velages.objects.select_related(
        "id_gestation",
        "id_gestation__id_reproduction",
        "id_gestation__id_reproduction__id_femelle"
    ).all().order_by("-date_velage")

    serializer_class = VelageSerializer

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
        return super().get_queryset().filter(
            id_gestation__id_reproduction__id_femelle__id_exploitation_id=
            self.request.tenant_exploitation_id
        )
