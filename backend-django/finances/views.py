from decimal import Decimal

from django.db.models import Sum, Q
from rest_framework import viewsets
from rest_framework.decorators import action
from rest_framework.exceptions import ValidationError
from rest_framework.response import Response

from .models import CategorieFinanciere, OperationFinanciere
from .serializers import (
    CategorieFinanciereSerializer,
    OperationFinanciereSerializer,
)
from config.permissions import (
    TenantServicePermission,
    TenantRolePermission,
)

ADMIN = {"ADMINISTRATEUR"}
RESPONSABLES = {"ADMINISTRATEUR", "RESPONSABLE"}
MEMBRES = {"ADMINISTRATEUR", "RESPONSABLE", "AGENT"}


class CategorieFinanciereViewSet(viewsets.ModelViewSet):
    serializer_class = CategorieFinanciereSerializer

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
        return CategorieFinanciere.objects.filter(
            id_exploitation_id=self.request.tenant_exploitation_id
        ).order_by("type", "nom")

    def perform_create(self, serializer):
        serializer.save(
            id_exploitation_id=self.request.tenant_exploitation_id
        )

    def perform_destroy(self, instance):
        if instance.operations.exists():
            raise ValidationError(
                "Cette catégorie possède déjà des opérations. "
                "Désactivez-la plutôt que de la supprimer."
            )

        instance.delete()


class OperationFinanciereViewSet(viewsets.ModelViewSet):
    serializer_class = OperationFinanciereSerializer

    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    role_permissions = {
        "create": MEMBRES,
        "update": RESPONSABLES,
        "partial_update": RESPONSABLES,
        "destroy": RESPONSABLES,
        "resume": MEMBRES,
    }

    def get_queryset(self):
        queryset = OperationFinanciere.objects.select_related(
            "id_categorie_financiere",
            "id_campagne",
            "id_cycle_production",
            "id_user",
        ).filter(
            id_exploitation_id=self.request.tenant_exploitation_id
        )

        campagne_id = self.request.query_params.get("id_campagne")
        if campagne_id:
            queryset = queryset.filter(id_campagne_id=campagne_id)

        type_operation = self.request.query_params.get("type")
        if type_operation in ["DEPENSE", "RECETTE"]:
            queryset = queryset.filter(type=type_operation)

        return queryset.order_by(
            "-date_operation",
            "-id_operation_financiere",
        )

    def perform_create(self, serializer):
        serializer.save(
            id_exploitation_id=self.request.tenant_exploitation_id,
            id_user_id=self.request.tenant_user_id,
        )

    @action(detail=False, methods=["get"])
    def resume(self, request):
        queryset = self.get_queryset()

        totaux = queryset.aggregate(
            recettes=Sum(
                "montant",
                filter=Q(type="RECETTE"),
            ),
            depenses=Sum(
                "montant",
                filter=Q(type="DEPENSE"),
            ),
        )

        recettes = totaux["recettes"] or Decimal("0.00")
        depenses = totaux["depenses"] or Decimal("0.00")
        resultat = recettes - depenses

        marge = None
        if recettes > 0:
            marge = (resultat / recettes) * Decimal("100")

        return Response({
            "total_recettes": str(recettes),
            "total_depenses": str(depenses),
            "resultat_net": str(resultat),
            "marge_pourcentage": (
                round(marge, 2) if marge is not None else None
            ),
            "nombre_operations": queryset.count(),
        })