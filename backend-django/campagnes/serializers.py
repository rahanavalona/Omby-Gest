from rest_framework import serializers
from .models import Campagne, CycleProduction


class CampagneSerializer(serializers.ModelSerializer):
    id_exploitation = serializers.IntegerField(
        source="id_exploitation_id",
        read_only=True
    )
    class Meta:
        model = Campagne
        fields = [
            "id_campagne",
            "id_exploitation",
            "nom",
            "description",
            "objectif",
            "date_debut",
            "date_fin",
            "statut",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_campagne",
            "id_exploitation",
            "created_at",
            "updated_at",
        ]

    def validate(self, attrs):
        debut = attrs.get(
            "date_debut",
            getattr(self.instance, "date_debut", None)
        )
        fin = attrs.get(
            "date_fin",
            getattr(self.instance, "date_fin", None)
        )

        if debut and fin and fin < debut:
            raise serializers.ValidationError({
                "date_fin": "La date de fin doit être postérieure à la date de début."
            })

        return attrs


class CycleProductionSerializer(serializers.ModelSerializer):
    id_campagne = serializers.PrimaryKeyRelatedField(
        queryset=Campagne.objects.all()
    )
    nom_campagne = serializers.CharField(
        source="id_campagne.nom",
        read_only=True
    )

    class Meta:
        model = CycleProduction
        fields = [
            "id_cycle_production",
            "id_campagne",
            "nom_campagne",
            "nom",
            "type_production",
            "description",
            "date_debut",
            "date_fin",
            "statut",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_cycle_production",
            "nom_campagne",
            "created_at",
            "updated_at",
        ]

    def validate(self, attrs):
        campagne = attrs.get(
            "id_campagne",
            getattr(self.instance, "id_campagne", None)
        )

        debut = attrs.get(
            "date_debut",
            getattr(self.instance, "date_debut", None)
        )
        fin = attrs.get(
            "date_fin",
            getattr(self.instance, "date_fin", None)
        )

        request = self.context.get("request")
        exploitation_id = getattr(
            request, "tenant_exploitation_id", None
        )

        if campagne and campagne.id_exploitation_id != exploitation_id:
            raise serializers.ValidationError({
                "id_campagne": "Cette campagne appartient à une autre exploitation."
            })

        if debut and fin and fin < debut:
            raise serializers.ValidationError({
                "date_fin": "La date de fin doit être postérieure à la date de début."
            })

        return attrs