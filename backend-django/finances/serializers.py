from rest_framework import serializers

from .models import CategorieFinanciere, OperationFinanciere
from campagnes.models import Campagne, CycleProduction


class CategorieFinanciereSerializer(serializers.ModelSerializer):
    class Meta:
        model = CategorieFinanciere
        fields = [
            "id_categorie_financiere",
            "id_exploitation",
            "nom",
            "type",
            "description",
            "actif",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_categorie_financiere",
            "id_exploitation",
            "created_at",
            "updated_at",
        ]


class OperationFinanciereSerializer(serializers.ModelSerializer):
    nom_categorie = serializers.CharField(
        source="id_categorie_financiere.nom",
        read_only=True
    )

    nom_campagne = serializers.CharField(
        source="id_campagne.nom",
        read_only=True,
        allow_null=True
    )

    nom_cycle = serializers.CharField(
        source="id_cycle_production.nom",
        read_only=True,
        allow_null=True
    )

    class Meta:
        model = OperationFinanciere
        fields = [
            "id_operation_financiere",
            "id_exploitation",
            "id_categorie_financiere",
            "nom_categorie",
            "id_campagne",
            "nom_campagne",
            "id_cycle_production",
            "nom_cycle",
            "id_user",
            "type",
            "libelle",
            "montant",
            "date_operation",
            "mode_paiement",
            "reference",
            "observation",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_operation_financiere",
            "id_exploitation",
            "id_user",
            "nom_categorie",
            "nom_campagne",
            "nom_cycle",
            "created_at",
            "updated_at",
        ]

    def validate_montant(self, value):
        if value <= 0:
            raise serializers.ValidationError(
                "Le montant doit être strictement positif."
            )
        return value

    def validate(self, attrs):
        request = self.context.get("request")
        exploitation_id = getattr(
            request, "tenant_exploitation_id", None
        )

        categorie = attrs.get(
            "id_categorie_financiere",
            getattr(self.instance, "id_categorie_financiere", None)
        )

        campagne = attrs.get(
            "id_campagne",
            getattr(self.instance, "id_campagne", None)
        )

        cycle = attrs.get(
            "id_cycle_production",
            getattr(self.instance, "id_cycle_production", None)
        )

        type_operation = attrs.get(
            "type",
            getattr(self.instance, "type", None)
        )

        if categorie:
            if categorie.id_exploitation_id != exploitation_id:
                raise serializers.ValidationError({
                    "id_categorie_financiere":
                        "Cette catégorie appartient à une autre exploitation."
                })

            if categorie.type != type_operation:
                raise serializers.ValidationError({
                    "type":
                        "Le type de l'opération doit correspondre à celui de la catégorie."
                })

            if not categorie.actif:
                raise serializers.ValidationError({
                    "id_categorie_financiere":
                        "Cette catégorie est désactivée."
                })

        if campagne and campagne.id_exploitation_id != exploitation_id:
            raise serializers.ValidationError({
                "id_campagne": "Cette campagne appartient à une autre exploitation."
            })

        if cycle:
            if cycle.id_campagne.id_exploitation_id != exploitation_id:
                raise serializers.ValidationError({
                    "id_cycle_production":
                        "Ce cycle appartient à une autre exploitation."
                })

            if campagne and cycle.id_campagne_id != campagne.id_campagne:
                raise serializers.ValidationError({
                    "id_cycle_production":
                        "Le cycle ne correspond pas à la campagne sélectionnée."
                })

        return attrs