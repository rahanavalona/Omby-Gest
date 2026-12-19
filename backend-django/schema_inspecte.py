# This is an auto-generated Django model module.
# You'll have to do the following manually to clean this up:
#   * Rearrange models' order
#   * Make sure each model has one field with primary_key=True
#   * Make sure each ForeignKey and OneToOneField has `on_delete` set to the desired behavior
#   * Remove `managed = False` lines if you wish to allow Django to create, modify, and delete the table
# Feel free to rename the models, but don't rename db_table values or field names.
from django.db import models


class Users(models.Model):
    id_user = models.BigAutoField(primary_key=True)
    nom = models.CharField(max_length=100)
    prenom = models.CharField(max_length=100)
    email = models.CharField(unique=True, max_length=255)
    email_verified_at = models.DateTimeField(blank=True, null=True)
    password = models.CharField(max_length=255)
    actif = models.IntegerField()
    remember_token = models.CharField(max_length=100, blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'users'


class Exploitations(models.Model):
    id_exploitation = models.BigAutoField(primary_key=True)
    nom = models.CharField(max_length=150)
    localisation = models.CharField(max_length=255)
    capacite = models.PositiveIntegerField(blank=True, null=True)
    telephone = models.CharField(max_length=20, blank=True, null=True)
    actif = models.IntegerField()
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'exploitations'


class UnitesProduction(models.Model):
    id_unite_production = models.BigAutoField(primary_key=True)
    id_exploitation = models.ForeignKey(Exploitations, models.DB_CASCADE, db_column='id_exploitation')
    nom = models.CharField(max_length=100)
    type = models.CharField(max_length=50)
    capacite = models.PositiveIntegerField(blank=True, null=True)
    description = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'unites_production'
        unique_together = (('id_exploitation', 'nom'),)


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


class Bovins(models.Model):
    id_bovin = models.BigAutoField(primary_key=True)
    id_exploitation = models.ForeignKey(Exploitations, models.DB_CASCADE, db_column='id_exploitation')
    id_race = models.ForeignKey(Races, models.DB_SET_NULL, db_column='id_race', blank=True, null=True)
    origine = models.CharField(max_length=15)
    id_mere = models.ForeignKey('self', models.DO_NOTHING, db_column='id_mere', blank=True, null=True)
    id_pere = models.ForeignKey('self', models.DO_NOTHING, db_column='id_pere', related_name='bovins_id_pere_set', blank=True, null=True)
    id_velage = models.ForeignKey('Velages', models.DB_SET_NULL, db_column='id_velage', blank=True, null=True)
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


class AffectationsBovins(models.Model):
    id_affectation_bovin = models.BigAutoField(primary_key=True)
    id_bovin = models.ForeignKey(Bovins, models.DB_CASCADE, db_column='id_bovin')
    id_unite_production = models.ForeignKey(UnitesProduction, models.DO_NOTHING, db_column='id_unite_production')
    date_debut = models.DateField()
    date_fin = models.DateField(blank=True, null=True)
    motif = models.CharField(max_length=255, blank=True, null=True)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'affectations_bovins'


class Reproductions(models.Model):
    id_reproduction = models.BigAutoField(primary_key=True)
    id_femelle = models.ForeignKey(Bovins, models.DO_NOTHING, db_column='id_femelle')
    id_male = models.ForeignKey(Bovins, models.DB_SET_NULL, db_column='id_male', related_name='reproductions_id_male_set', blank=True, null=True)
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
    id_reproduction = models.OneToOneField(Reproductions, models.DO_NOTHING, db_column='id_reproduction')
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
    id_gestation = models.OneToOneField(Gestations, models.DO_NOTHING, db_column='id_gestation')
    date_velage = models.DateField()
    nombre_veaux = models.PositiveIntegerField()
    type_velage = models.CharField(max_length=10)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'velages'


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


class Vaccinations(models.Model):
    id_vaccination = models.BigAutoField(primary_key=True)
    id_bovin = models.ForeignKey(Bovins, models.DO_NOTHING, db_column='id_bovin')
    id_vaccin = models.ForeignKey(Vaccins, models.DO_NOTHING, db_column='id_vaccin')
    id_user = models.ForeignKey(Users, models.DB_SET_NULL, db_column='id_user', blank=True, null=True)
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


class ProductionsLait(models.Model):
    id_production_lait = models.BigAutoField(primary_key=True)
    id_bovin = models.ForeignKey(Bovins, models.DO_NOTHING, db_column='id_bovin')
    id_user = models.ForeignKey(Users, models.DB_SET_NULL, db_column='id_user', blank=True, null=True)
    date_production = models.DateField()
    periode = models.CharField(max_length=5)
    quantite_litres = models.DecimalField(max_digits=8, decimal_places=2)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'productions_lait'
        unique_together = (('id_bovin', 'date_production', 'periode'),)
