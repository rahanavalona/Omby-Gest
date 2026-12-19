from django.db import models


class Races(models.Model):
    id_race = models.BigAutoField(primary_key=True)
    nom = models.CharField(unique=True, max_length=100)
    description = models.TextField(blank=True, null=True)
    origine = models.CharField(max_length=100, blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'races'

    def __str__(self):
        return self.nom


class Bovins(models.Model):
    id_bovin = models.BigAutoField(primary_key=True)

    id_exploitation = models.ForeignKey(
        'exploitations.Exploitations',
        models.DO_NOTHING,
        db_column='id_exploitation'
    )

    id_race = models.ForeignKey(
        Races,
        models.DO_NOTHING,
        db_column='id_race',
        blank=True,
        null=True
    )

    origine = models.CharField(max_length=15)

    id_mere = models.ForeignKey(
        'self',
        models.DO_NOTHING,
        db_column='id_mere',
        blank=True,
        null=True,
        related_name='veaux_comme_mere'
    )

    id_pere = models.ForeignKey(
        'self',
        models.DO_NOTHING,
        db_column='id_pere',
        blank=True,
        null=True,
        related_name='veaux_comme_pere'
    )

    id_velage = models.ForeignKey(
        'reproduction.Velages',
        models.DO_NOTHING,
        db_column='id_velage',
        blank=True,
        null=True
    )

    numero_identification = models.CharField(max_length=50)
    nom = models.CharField(max_length=100, blank=True, null=True)
    sexe = models.CharField(max_length=7)
    date_naissance = models.DateField(blank=True, null=True)
    robe = models.CharField(max_length=100, blank=True, null=True)
    photo = models.CharField(max_length=255, blank=True, null=True)
    statut = models.CharField(max_length=6)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'bovins'
        unique_together = (('id_exploitation', 'numero_identification'),)

    def __str__(self):
        return f"{self.numero_identification} - {self.nom or 'Sans nom'}"


class AffectationsBovins(models.Model):
    id_affectation_bovin = models.BigAutoField(primary_key=True)

    id_bovin = models.ForeignKey(
        Bovins,
        models.DO_NOTHING,
        db_column='id_bovin'
    )

    id_unite_production = models.ForeignKey(
        'exploitations.UnitesProduction',
        models.DO_NOTHING,
        db_column='id_unite_production'
    )

    date_debut = models.DateField()
    date_fin = models.DateField(blank=True, null=True)
    motif = models.CharField(max_length=255, blank=True, null=True)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'affectations_bovins'