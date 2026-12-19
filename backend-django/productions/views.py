from rest_framework import viewsets

from .models import ProductionsLait
from .serializers import ProductionLaitSerializer
from config.permissions import (
    TenantServicePermission,
    TenantRolePermission,
)

ADMIN = {"ADMINISTRATEUR"}
RESPONSABLES = {"ADMINISTRATEUR", "RESPONSABLE"}
ENREGISTREURS = {"ADMINISTRATEUR", "RESPONSABLE", "AGENT"}


class ProductionLaitViewSet(viewsets.ModelViewSet):
    queryset = ProductionsLait.objects.select_related(
        "id_bovin",
        "id_user"
    ).all().order_by("-date_production")

    serializer_class = ProductionLaitSerializer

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
            id_bovin__id_exploitation_id=self.request.tenant_exploitation_id
        )

    def perform_create(self, serializer):
        serializer.save(id_user_id=self.request.tenant_user_id)
