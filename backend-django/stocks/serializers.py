
from django.utils import timezone
from rest_framework import serializers

from .models import Intrant, Stock, MouvementStock


class IntrantSerializer(serializers.ModelSerializer):
    class Meta:
        model = Intrant
        fields = [
            "id_intrant",
            "nom",
            "categorie",
            "unite_mesure",
            "description",
            "actif",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_intrant",
            "created_at",
            "updated_at",
        ]


class StockSerializer(serializers.ModelSerializer):
    nom_intrant = serializers.CharField(
        source="id_intrant.nom",
        read_only=True
    )
    unite_mesure = serializers.CharField(
        source="id_intrant.unite_mesure",
        read_only=True
    )

    class Meta:
        model = Stock
        fields = [
            "id_stock",
            "id_intrant",
            "nom_intrant",
            "unite_mesure",
            "quantite",
            "seuil_alerte",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_stock",
            "id_intrant",
            "nom_intrant",
            "unite_mesure",
            "quantite",
            "created_at",
            "updated_at",
        ]


class StockSeuilAlerteSerializer(serializers.ModelSerializer):
    class Meta:
        model = Stock
        fields = ["seuil_alerte"]

    def validate_seuil_alerte(self, value):
        if value < 0:
            raise serializers.ValidationError(
                "Le seuil d'alerte doit être positif ou nul."
            )
        return value


class MouvementStockSerializer(serializers.ModelSerializer):
    nom_intrant = serializers.CharField(
        source="id_stock.id_intrant.nom",
        read_only=True
    )
    id_user = serializers.IntegerField(
        source="id_user_id",
        read_only=True
    )

    class Meta:
        model = MouvementStock
        fields = [
            "id_mouvement",
            "id_stock",
            "nom_intrant",
            "id_user",
            "type_mouvement",
            "quantite",
            "motif",
            "date_mouvement",
        ]
        read_only_fields = fields


class MouvementStockCreateSerializer(serializers.ModelSerializer):
    id_stock = serializers.PrimaryKeyRelatedField(
        queryset=Stock.objects.all()
    )
    date_mouvement = serializers.DateTimeField(
        required=False,
        default=timezone.now
    )

    class Meta:
        model = MouvementStock
        fields = [
            "id_stock",
            "type_mouvement",
            "quantite",
            "motif",
            "date_mouvement",
        ]

    def validate(self, attrs):
        request = self.context.get("request")
        exploitation_id = getattr(
            request,
            "tenant_exploitation_id",
            None
        )

        stock = attrs.get(
            "id_stock",
            getattr(self.instance, "id_stock", None)
        )

        if not exploitation_id or not stock:
            raise serializers.ValidationError(
                "Contexte d'exploitation ou stock invalide."
            )

        if stock.id_exploitation_id != exploitation_id:
            raise serializers.ValidationError({
                "id_stock":
                    "Ce stock n'appartient pas à votre exploitation."
            })

        type_mouvement = attrs.get("type_mouvement")
        quantite = attrs.get("quantite")

        if quantite is not None:
            if type_mouvement in ["ENTREE", "SORTIE"] and quantite <= 0:
                raise serializers.ValidationError({
                    "quantite":
                        "La quantité doit être strictement positive."
                })

            if type_mouvement == "AJUSTEMENT" and quantite == 0:
                raise serializers.ValidationError({
                    "quantite":
                        "Un ajustement doit avoir une quantité non nulle."
                })

        return attrs

