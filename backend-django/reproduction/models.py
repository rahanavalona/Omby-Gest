from django.db import models


class Reproductions(models.Model):
    id_reproduction = models.BigAutoField(primary_key=True)

    id_femelle = models.ForeignKey(
        'bovins.Bovins',
        models.DO_NOTHING,
        db_column='id_femelle',
        related_name='reproductions_femelle'
    )

    id_male = models.ForeignKey(
        'bovins.Bovins',
        models.DO_NOTHING,
        db_column='id_male',
        blank=True,
        null=True,
        related_name='reproductions_male'
    )

    date_reproduction = models.DateField()
    mode_reproduction = models.CharField(max_length=25)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'reproductions'


class Gestations(models.Model):
    id_gestation = models.BigAutoField(primary_key=True)

    id_reproduction = models.OneToOneField(
        Reproductions,
        models.DO_NOTHING,
        db_column='id_reproduction'
    )

    date_confirmation = models.DateField()
    date_prevue_velage = models.DateField(blank=True, null=True)
    date_fin = models.DateField(blank=True, null=True)
    statut = models.CharField(max_length=8)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'gestations'


class Velages(models.Model):
    id_velage = models.BigAutoField(primary_key=True)

    id_gestation = models.OneToOneField(
        Gestations,
        models.DO_NOTHING,
        db_column='id_gestation'
    )

    date_velage = models.DateField()
    nombre_veaux = models.PositiveIntegerField()
    type_velage = models.CharField(max_length=10)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'velages'