from rest_framework import serializers

from .models import Bovins, Races


class RaceSerializer(serializers.ModelSerializer):
    class Meta:
        model = Races
        fields = [
            'id_race',
            'nom',
            'description',
            'origine',
            'created_at',
            'updated_at',
        ]
        read_only_fields = ['id_race', 'created_at', 'updated_at']


class BovinSerializer(serializers.ModelSerializer):
    class Meta:
        model = Bovins
        fields = [
            'id_bovin',
            'id_exploitation',
            'id_race',
            'origine',
            'id_mere',
            'id_pere',
            'id_velage',
            'numero_identification',
            'nom',
            'sexe',
            'date_naissance',
            'robe',
            'photo',
            'statut',
            'created_at',
            'updated_at',
        ]
        read_only_fields = [
            'id_bovin',
            'id_exploitation',
            'created_at',
            'updated_at',
        ]

    def validate(self, attrs):
        request = self.context.get('request')
        exploitation_id = getattr(
            request, 'tenant_exploitation_id', None
        )

        if not exploitation_id:
            raise serializers.ValidationError(
                "Contexte d'exploitation non autorisé."
            )

        if (
            self.instance
            and self.instance.id_exploitation_id != exploitation_id
        ):
            raise serializers.ValidationError(
                "Ce bovin n'appartient pas à votre exploitation."
            )

        numero = attrs.get(
            'numero_identification',
            getattr(self.instance, 'numero_identification', None)
        )

        sexe = attrs.get(
            'sexe',
            getattr(self.instance, 'sexe', None)
        )

        mere = attrs.get(
            'id_mere',
            getattr(self.instance, 'id_mere', None)
        )

        pere = attrs.get(
            'id_pere',
            getattr(self.instance, 'id_pere', None)
        )

        velage = attrs.get(
            'id_velage',
            getattr(self.instance, 'id_velage', None)
        )

        errors = {}

        # Vérifier l'unicité du numéro dans l'exploitation.
        if numero:
            doublons = Bovins.objects.filter(
                id_exploitation_id=exploitation_id,
                numero_identification=numero
            )

            if self.instance:
                doublons = doublons.exclude(pk=self.instance.pk)

            if doublons.exists():
                errors['numero_identification'] = (
                    "Ce numéro existe déjà dans cette exploitation."
                )

        # Vérifier la mère.
        if mere:
            if self.instance and mere.pk == self.instance.pk:
                errors['id_mere'] = (
                    "Un bovin ne peut pas être sa propre mère."
                )
            elif mere.id_exploitation_id != exploitation_id:
                errors['id_mere'] = (
                    "La mère doit appartenir à la même exploitation."
                )
            elif mere.sexe != 'FEMELLE':
                errors['id_mere'] = (
                    "La mère doit être de sexe FEMELLE."
                )

        # Vérifier le père.
        if pere:
            if self.instance and pere.pk == self.instance.pk:
                errors['id_pere'] = (
                    "Un bovin ne peut pas être son propre père."
                )
            elif pere.id_exploitation_id != exploitation_id:
                errors['id_pere'] = (
                    "Le père doit appartenir à la même exploitation."
                )
            elif pere.sexe != 'MALE':
                errors['id_pere'] = (
                    "Le père doit être de sexe MALE."
                )

        if mere and pere and mere.pk == pere.pk:
            errors['id_pere'] = (
                "La mère et le père doivent être deux bovins différents."
            )

        # Vérifier que le vêlage appartient à la même exploitation.
        if velage:
            exploitation_velage = (
                velage.id_gestation
                .id_reproduction
                .id_femelle
                .id_exploitation_id
            )

            if exploitation_velage != exploitation_id:
                errors['id_velage'] = (
                    "Ce vêlage appartient à une autre exploitation."
                )

        if errors:
            raise serializers.ValidationError(errors)

        return attrs
