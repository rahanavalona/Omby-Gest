
from rest_framework import viewsets

from dossiers_sanitaires.models import DossiersSanitaires
from dossiers_sanitaires.serializers import DossierSanitaireSerializer

from config.permissions import (
    TenantServicePermission,
    TenantRolePermission,
)


class DossierSanitaireViewSet(viewsets.ModelViewSet):

    serializer_class = DossierSanitaireSerializer

    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    role_permissions = {
        "create": {"ADMINISTRATEUR", "RESPONSABLE"},
        "update": {"ADMINISTRATEUR", "RESPONSABLE"},
        "partial_update": {"ADMINISTRATEUR", "RESPONSABLE"},
        "destroy": {"ADMINISTRATEUR"},
    }

    def get_queryset(self):
        return (
            DossiersSanitaires.objects
            .filter(
                id_exploitation_id=self.request.tenant_exploitation_id
            )
            .select_related("id_bovin")
            .order_by("-date_consultation")
        )

    def perform_create(self, serializer):
        serializer.save()
