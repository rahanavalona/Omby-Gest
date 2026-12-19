
from decimal import Decimal

from django.db import transaction
from django.db.models import F
from rest_framework import status, viewsets
from rest_framework.decorators import action
from rest_framework.exceptions import ValidationError
from rest_framework.response import Response

from .models import Intrant, Stock, MouvementStock
from .serializers import (
    IntrantSerializer,
    StockSerializer,
    StockSeuilAlerteSerializer,
    MouvementStockSerializer,
    MouvementStockCreateSerializer,
)
from config.permissions import (
    TenantServicePermission,
    TenantRolePermission,
)

ADMIN = {"ADMINISTRATEUR"}
RESPONSABLES = {"ADMINISTRATEUR", "RESPONSABLE"}
ENREGISTREURS = {"ADMINISTRATEUR", "RESPONSABLE", "AGENT"}


class IntrantViewSet(viewsets.ModelViewSet):
    serializer_class = IntrantSerializer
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
        return Intrant.objects.filter(
            id_exploitation_id=self.request.tenant_exploitation_id
        ).order_by("nom")

    @transaction.atomic
    def perform_create(self, serializer):
        intrant = serializer.save(
            id_exploitation_id=self.request.tenant_exploitation_id
        )

        Stock.objects.get_or_create(
            id_exploitation_id=self.request.tenant_exploitation_id,
            id_intrant=intrant,
            defaults={
                "quantite": Decimal("0"),
                "seuil_alerte": Decimal("0"),
            },
        )

    def destroy(self, request, *args, **kwargs):
        raise ValidationError(
            "La suppression d'un intrant est interdite. Désactivez-le plutôt."
        )


class StockViewSet(viewsets.ReadOnlyModelViewSet):
    serializer_class = StockSerializer
    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    role_permissions = {
        "alertes": ENREGISTREURS,
        "seuil_alerte": RESPONSABLES,
    }

    def get_queryset(self):
        return Stock.objects.select_related(
            "id_intrant"
        ).filter(
            id_exploitation_id=self.request.tenant_exploitation_id
        ).order_by("id_intrant__nom")

    @action(detail=False, methods=["get"])
    def alertes(self, request):
        stocks = self.get_queryset().filter(
            quantite__lte=F("seuil_alerte")
        )

        serializer = self.get_serializer(stocks, many=True)
        return Response(serializer.data)

    @action(detail=True, methods=["patch"], url_path="seuil-alerte")
    def seuil_alerte(self, request, pk=None):
        stock = self.get_object()

        serializer = StockSeuilAlerteSerializer(
            stock,
            data=request.data,
            partial=True
        )
        serializer.is_valid(raise_exception=True)
        serializer.save()

        return Response(
            StockSerializer(
                stock,
                context=self.get_serializer_context()
            ).data
        )


class MouvementStockViewSet(viewsets.ModelViewSet):
    serializer_class = MouvementStockSerializer
    permission_classes = [
        TenantServicePermission,
        TenantRolePermission,
    ]

    http_method_names = ["get", "post", "head", "options"]

    role_permissions = {
        "create": ENREGISTREURS,
    }

    def get_queryset(self):
        return MouvementStock.objects.select_related(
            "id_stock",
            "id_stock__id_intrant",
            "id_user",
        ).filter(
            id_exploitation_id=self.request.tenant_exploitation_id
        ).order_by("-date_mouvement")

    def get_serializer_class(self):
        if self.action == "create":
            return MouvementStockCreateSerializer
        return MouvementStockSerializer

    def create(self, request, *args, **kwargs):
        serializer = self.get_serializer(data=request.data)
        serializer.is_valid(raise_exception=True)

        stock_id = serializer.validated_data["id_stock"].pk
        type_mouvement = serializer.validated_data["type_mouvement"]
        quantite = serializer.validated_data["quantite"]
        exploitation_id = request.tenant_exploitation_id

        with transaction.atomic():
            try:
                stock = Stock.objects.select_for_update().get(
                    pk=stock_id,
                    id_exploitation_id=exploitation_id,
                )
            except Stock.DoesNotExist:
                raise ValidationError({
                    "id_stock": "Stock introuvable dans cette exploitation."
                })

            if type_mouvement == "ENTREE":
                nouvelle_quantite = stock.quantite + quantite

            elif type_mouvement == "SORTIE":
                nouvelle_quantite = stock.quantite - quantite

            elif type_mouvement == "AJUSTEMENT":
                nouvelle_quantite = stock.quantite + quantite

            else:
                raise ValidationError({
                    "type_mouvement": "Type de mouvement invalide."
                })

            if nouvelle_quantite < Decimal("0"):
                raise ValidationError({
                    "quantite": (
                        f"Stock insuffisant. Disponible : {stock.quantite}."
                    )
                })

            stock.quantite = nouvelle_quantite
            stock.save(update_fields=["quantite", "updated_at"])

            mouvement = MouvementStock.objects.create(
                id_exploitation_id=exploitation_id,
                id_stock=stock,
                id_user_id=request.tenant_user_id,
                type_mouvement=type_mouvement,
                quantite=quantite,
                motif=serializer.validated_data["motif"],
                date_mouvement=serializer.validated_data["date_mouvement"],
            )

        response_serializer = MouvementStockSerializer(
            mouvement,
            context=self.get_serializer_context(),
        )

        return Response(
            response_serializer.data,
            status=status.HTTP_201_CREATED,
        )

