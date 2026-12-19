from rest_framework import serializers

from .models import Vaccins, Vaccinations


class VaccinSerializer(serializers.ModelSerializer):
    class Meta:
        model = Vaccins
        fields = [
            'id_vaccin',
            'nom',
            'maladie_cible',
            'description',
            'laboratoire',
            'actif',
            'created_at',
            'updated_at',
        ]
        read_only_fields = [
            'id_vaccin',
            'created_at',
            'updated_at',
        ]


class VaccinationSerializer(serializers.ModelSerializer):
    class Meta:
        model = Vaccinations
        fields = [
            'id_vaccination',
            'id_bovin',
            'id_vaccin',
            'id_user',
            'date_vaccination',
            'dose',
            'numero_lot',
            'date_prochain_rappel',
            'observation',
            'created_at',
            'updated_at',
        ]
        read_only_fields = [
            'id_vaccination',
            'id_user',
            'created_at',
            'updated_at',
        ]

    def validate(self, attrs):
        request = self.context.get('request')
        exploitation_id = getattr(
            request, 'tenant_exploitation_id', None
        )

        bovin = attrs.get(
            'id_bovin',
            getattr(self.instance, 'id_bovin', None)
        )

        if not exploitation_id or not bovin:
            raise serializers.ValidationError(
                "Contexte d'exploitation ou bovin invalide."
            )

        if bovin.id_exploitation_id != exploitation_id:
            raise serializers.ValidationError({
                'id_bovin':
                    "Ce bovin n'appartient pas à votre exploitation."
            })

        date_vaccination = attrs.get(
            'date_vaccination',
            getattr(self.instance, 'date_vaccination', None)
        )

        rappel = attrs.get(
            'date_prochain_rappel',
            getattr(self.instance, 'date_prochain_rappel', None)
        )

        if rappel and date_vaccination and rappel < date_vaccination:
            raise serializers.ValidationError({
                'date_prochain_rappel':
                    "La date du rappel doit être postérieure à la vaccination."
            })

        return attrs
