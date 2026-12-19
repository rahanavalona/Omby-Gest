
from django.db import models


class Vaccins(models.Model):
    id_vaccin = models.BigAutoField(primary_key=True)
    nom = models.CharField(max_length=150)
    maladie_cible = models.CharField(max_length=150)
    description = models.TextField(blank=True, null=True)
    laboratoire = models.CharField(max_length=150, blank=True, null=True)
    actif = models.IntegerField()
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'vaccins'
        unique_together = (('nom', 'maladie_cible'),)

    def __str__(self):
        return self.nom


class Vaccinations(models.Model):
    id_vaccination = models.BigAutoField(primary_key=True)

    id_bovin = models.ForeignKey(
        'bovins.Bovins',
        models.DO_NOTHING,
        db_column='id_bovin'
    )

    id_vaccin = models.ForeignKey(
        Vaccins,
        models.DO_NOTHING,
        db_column='id_vaccin'
    )

    id_user = models.ForeignKey(
        'utilisateurs.Users',
        models.DO_NOTHING,
        db_column='id_user',
        blank=True,
        null=True
    )

    date_vaccination = models.DateField()
    dose = models.CharField(max_length=50, blank=True, null=True)
    numero_lot = models.CharField(max_length=100, blank=True, null=True)
    date_prochain_rappel = models.DateField(blank=True, null=True)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'vaccinations'
