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

    def __str__(self):
        return self.email


class ExploitationUser(models.Model):
    id_exploitation_user = models.BigAutoField(primary_key=True)

    id_user = models.ForeignKey(
        Users,
        models.DO_NOTHING,
        db_column='id_user',
        related_name='attributions_exploitations'
    )

    id_exploitation = models.ForeignKey(
        'exploitations.Exploitations',
        models.DO_NOTHING,
        db_column='id_exploitation',
        related_name='attributions_utilisateurs'
    )

    role = models.CharField(max_length=20)
    date_attribution = models.DateField()
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'exploitation_user'
        unique_together = (('id_exploitation', 'id_user'),)
