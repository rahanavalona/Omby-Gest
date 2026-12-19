
import json

from rest_framework import serializers

from dossiers_sanitaires.models import DossiersSanitaires
from cryptographie.services.crypto_service import (
    aes256_encrypt,
    aes256_decrypt,
)


class DossierSanitaireSerializer(serializers.ModelSerializer):

    maladie = serializers.CharField(write_only=True, required=False, allow_blank=True)
    diagnostic = serializers.CharField(write_only=True, required=False, allow_blank=True)
    traitement = serializers.CharField(write_only=True, required=False, allow_blank=True)
    observations = serializers.CharField(write_only=True, required=False, allow_blank=True)

    donnees_medicales = serializers.SerializerMethodField()

    class Meta:
        model = DossiersSanitaires
        fields = [
            'id_dossier_sanitaire',
            'id_bovin',
            'date_consultation',
            'maladie',
            'diagnostic',
            'traitement',
            'observations',
            'donnees_medicales',
            'created_at',
            'updated_at',
        ]

        read_only_fields = [
            'id_dossier_sanitaire',
            'donnees_medicales',
            'created_at',
            'updated_at',
        ]

    def validate_id_bovin(self, bovin):
        request = self.context.get('request')
        exploitation_id = getattr(
            request,
            'tenant_exploitation_id',
            None
        )

        if bovin.id_exploitation_id != exploitation_id:
            raise serializers.ValidationError(
                "Ce bovin n'appartient pas à votre exploitation."
            )

        return bovin

    def validate(self, attrs):
        fields = [
            'maladie',
            'diagnostic',
            'traitement',
            'observations',
        ]

        if self.instance is None:
            if not any(attrs.get(field) for field in fields):
                raise serializers.ValidationError(
                    "Renseignez au moins une information médicale."
                )

        return attrs

    def create(self, validated_data):
        exploitation_id = self.context['request'].tenant_exploitation_id

        medical_data = {
            'maladie': validated_data.pop('maladie', ''),
            'diagnostic': validated_data.pop('diagnostic', ''),
            'traitement': validated_data.pop('traitement', ''),
            'observations': validated_data.pop('observations', ''),
        }

        validated_data['id_exploitation_id'] = exploitation_id

        validated_data['donnees_chiffrees'] = aes256_encrypt(
            json.dumps(medical_data, ensure_ascii=False)
        )

        return DossiersSanitaires.objects.create(**validated_data)

    def update(self, instance, validated_data):
        medical_fields = [
            'maladie',
            'diagnostic',
            'traitement',
            'observations',
        ]

        medical_data = json.loads(
            aes256_decrypt(instance.donnees_chiffrees)
        )

        for field in medical_fields:
            if field in validated_data:
                medical_data[field] = validated_data.pop(field)

        instance.donnees_chiffrees = aes256_encrypt(
            json.dumps(medical_data, ensure_ascii=False)
        )

        for field, value in validated_data.items():
            setattr(instance, field, value)

        instance.save()
        return instance

    def get_donnees_medicales(self, instance):
        try:
            return json.loads(
                aes256_decrypt(instance.donnees_chiffrees)
            )
        except (ValueError, TypeError):
            raise serializers.ValidationError(
                "Impossible de lire les données médicales."
            )
