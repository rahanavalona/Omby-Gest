from rest_framework import viewsets, mixins

from .models import Bovins, Races
from .serializers import BovinSerializer, RaceSerializer
from config.permissions import (
    InternalServicePermission,
    TenantServicePermission,
    TenantRolePermission,
)

ADMIN = {"ADMINISTRATEUR"}
RESPONSABLES = {"ADMINISTRATEUR", "RESPONSABLE"}


class BovinViewSet(viewsets.ModelViewSet):
    queryset = Bovins.objects.select_related(
        "id_exploitation",
        "id_race",
        "id_mere",
        "id_pere",
    ).all()

    serializer_class = BovinSerializer

    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    role_permissions = {
        "create": RESPONSABLES,
        "update": RESPONSABLES,
        "partial_update": RESPONSABLES,
        "destroy": ADMIN,
    }

    def get_queryset(self):
        queryset = super().get_queryset().filter(
            id_exploitation_id=self.request.tenant_exploitation_id
        )

        sexe = self.request.query_params.get("sexe")
        statut = self.request.query_params.get("statut")

        if sexe:
            queryset = queryset.filter(sexe=sexe)

        if statut:
            queryset = queryset.filter(statut=statut)

        return queryset.order_by("-id_bovin")

    def perform_create(self, serializer):
        serializer.save(
            id_exploitation_id=self.request.tenant_exploitation_id
        )

    def perform_update(self, serializer):
        serializer.save(
            id_exploitation_id=self.request.tenant_exploitation_id
        )


class RaceViewSet(
    mixins.ListModelMixin,
    mixins.RetrieveModelMixin,
    viewsets.GenericViewSet,
):
    queryset = Races.objects.all().order_by("nom")
    serializer_class = RaceSerializer
    permission_classes = [InternalServicePermission]
