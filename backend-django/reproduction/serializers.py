from rest_framework import serializers

from .models import Reproductions, Gestations, Velages


def get_tenant_id(serializer):
    request = serializer.context.get("request")
    return getattr(request, "tenant_exploitation_id", None)


class ReproductionSerializer(serializers.ModelSerializer):
    class Meta:
        model = Reproductions
        fields = [
            "id_reproduction",
            "id_femelle",
            "id_male",
            "date_reproduction",
            "mode_reproduction",
            "observation",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_reproduction",
            "created_at",
            "updated_at",
        ]

    def validate(self, attrs):
        tenant_id = get_tenant_id(self)

        femelle = attrs.get(
            "id_femelle",
            getattr(self.instance, "id_femelle", None)
        )

        male = attrs.get(
            "id_male",
            getattr(self.instance, "id_male", None)
        )

        errors = {}

        if not tenant_id or not femelle:
            raise serializers.ValidationError(
                "Exploitation ou femelle invalide."
            )

        if femelle.id_exploitation_id != tenant_id:
            errors["id_femelle"] = (
                "Cette femelle n'appartient pas à votre exploitation."
            )

        if femelle.sexe != "FEMELLE":
            errors["id_femelle"] = (
                "La femelle doit être de sexe FEMELLE."
            )

        if male:
            if male.id_exploitation_id != tenant_id:
                errors["id_male"] = (
                    "Ce mâle n'appartient pas à votre exploitation."
                )
            elif male.sexe != "MALE":
                errors["id_male"] = (
                    "Le reproducteur doit être de sexe MALE."
                )

            if male.pk == femelle.pk:
                errors["id_male"] = (
                    "La femelle et le mâle doivent être différents."
                )

        date_reproduction = attrs.get(
            "date_reproduction",
            getattr(self.instance, "date_reproduction", None)
        )

        if (
            self.instance
            and date_reproduction
            and self.instance.id_reproduction
            and self.instance.id_femelle.id_exploitation_id != tenant_id
        ):
            errors["id_femelle"] = "Accès interdit."

        if errors:
            raise serializers.ValidationError(errors)

        return attrs


class GestationSerializer(serializers.ModelSerializer):
    class Meta:
        model = Gestations
        fields = [
            "id_gestation",
            "id_reproduction",
            "date_confirmation",
            "date_prevue_velage",
            "date_fin",
            "statut",
            "observation",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_gestation",
            "created_at",
            "updated_at",
        ]

    def validate(self, attrs):
        tenant_id = get_tenant_id(self)

        reproduction = attrs.get(
            "id_reproduction",
            getattr(self.instance, "id_reproduction", None)
        )

        if (
            not tenant_id
            or not reproduction
            or reproduction.id_femelle.id_exploitation_id != tenant_id
        ):
            raise serializers.ValidationError({
                "id_reproduction":
                    "Cette reproduction n'appartient pas à votre exploitation."
            })

        date_confirmation = attrs.get(
            "date_confirmation",
            getattr(self.instance, "date_confirmation", None)
        )

        date_prevue = attrs.get(
            "date_prevue_velage",
            getattr(self.instance, "date_prevue_velage", None)
        )

        date_fin = attrs.get(
            "date_fin",
            getattr(self.instance, "date_fin", None)
        )

        errors = {}

        if (
            date_confirmation
            and date_confirmation < reproduction.date_reproduction
        ):
            errors["date_confirmation"] = (
                "La confirmation ne peut pas précéder la reproduction."
            )

        if date_prevue and date_confirmation and date_prevue < date_confirmation:
            errors["date_prevue_velage"] = (
                "La date prévue du vêlage doit suivre la confirmation."
            )

        if date_fin and date_confirmation and date_fin < date_confirmation:
            errors["date_fin"] = (
                "La date de fin doit suivre la confirmation."
            )

        if errors:
            raise serializers.ValidationError(errors)

        return attrs


class VelageSerializer(serializers.ModelSerializer):
    class Meta:
        model = Velages
        fields = [
            "id_velage",
            "id_gestation",
            "date_velage",
            "nombre_veaux",
            "type_velage",
            "observation",
            "created_at",
            "updated_at",
        ]
        read_only_fields = [
            "id_velage",
            "created_at",
            "updated_at",
        ]

    def validate(self, attrs):
        tenant_id = get_tenant_id(self)

        gestation = attrs.get(
            "id_gestation",
            getattr(self.instance, "id_gestation", None)
        )

        if (
            not tenant_id
            or not gestation
            or gestation.id_reproduction.id_femelle.id_exploitation_id
            != tenant_id
        ):
            raise serializers.ValidationError({
                "id_gestation":
                    "Cette gestation n'appartient pas à votre exploitation."
            })

        nombre_veaux = attrs.get(
            "nombre_veaux",
            getattr(self.instance, "nombre_veaux", None)
        )

        if nombre_veaux is not None and nombre_veaux < 1:
            raise serializers.ValidationError({
                "nombre_veaux": "Le nombre de veaux doit être au moins égal à 1."
            })

        date_velage = attrs.get(
            "date_velage",
            getattr(self.instance, "date_velage", None)
        )

        if (
            date_velage
            and date_velage < gestation.date_confirmation
        ):
            raise serializers.ValidationError({
                "date_velage":
                    "Le vêlage ne peut pas précéder la confirmation de gestation."
            })

        return attrs
