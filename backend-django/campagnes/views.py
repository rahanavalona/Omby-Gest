from rest_framework import viewsets
from rest_framework.exceptions import ValidationError

from .models import Campagne, CycleProduction
from .serializers import (
    CampagneSerializer,
    CycleProductionSerializer,
)
from config.permissions import (
    TenantServicePermission,
    TenantRolePermission,
)

ADMIN = {"ADMINISTRATEUR"}
RESPONSABLES = {"ADMINISTRATEUR", "RESPONSABLE"}


class CampagneViewSet(viewsets.ModelViewSet):
    serializer_class = CampagneSerializer

    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    role_permissions = {
        "create": RESPONSABLES,
        "update": RESPONSABLES,
        "partial_update": RESPONSABLES,
        "destroy": RESPONSABLES,
    }

    def get_queryset(self):
        return Campagne.objects.filter(
            id_exploitation_id=self.request.tenant_exploitation_id
        ).order_by("-date_debut")

    def perform_create(self, serializer):
        serializer.save(
            id_exploitation_id=self.request.tenant_exploitation_id
        )


class CycleProductionViewSet(viewsets.ModelViewSet):
    serializer_class = CycleProductionSerializer

    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    role_permissions = {
        "create": RESPONSABLES,
        "update": RESPONSABLES,
        "partial_update": RESPONSABLES,
        "destroy": RESPONSABLES,
    }

    def get_queryset(self):
        return CycleProduction.objects.filter(
            id_campagne__id_exploitation_id=
            self.request.tenant_exploitation_id
        ).select_related("id_campagne").order_by("-date_debut")

    def perform_destroy(self, instance):
        if instance.operations_financieres.exists():
            raise ValidationError(
                "Impossible de supprimer ce cycle : "
                "il est associé à des opérations financières."
            )

        instance.delete()