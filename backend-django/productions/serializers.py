from rest_framework import serializers

from .models import ProductionsLait


class ProductionLaitSerializer(serializers.ModelSerializer):
    class Meta:
        model = ProductionsLait
        fields = [
            'id_production_lait',
            'id_bovin',
            'id_user',
            'date_production',
            'periode',
            'quantite_litres',
            'observation',
            'created_at',
            'updated_at',
        ]
        read_only_fields = [
            'id_production_lait',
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
                'id_bovin': "Ce bovin n'appartient pas à votre exploitation."
            })

        quantite = attrs.get(
            'quantite_litres',
            getattr(self.instance, 'quantite_litres', None)
        )

        if quantite is not None and quantite <= 0:
            raise serializers.ValidationError({
                'quantite_litres':
                    "La quantité produite doit être supérieure à zéro."
            })

        periode = attrs.get(
            'periode',
            getattr(self.instance, 'periode', None)
        )

        if periode:
            periode = periode.upper()
            if periode not in ['MATIN', 'SOIR']:
                raise serializers.ValidationError({
                    'periode': "La période doit être MATIN ou SOIR."
                })
            attrs['periode'] = periode

        return attrs
