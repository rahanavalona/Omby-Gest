from django.db import models


class DossiersSanitaires(models.Model):

    id_dossier_sanitaire = models.BigAutoField(
        primary_key=True
    )

    id_exploitation = models.ForeignKey(
        'exploitations.Exploitations',
        models.DO_NOTHING,
        db_column='id_exploitation'
    )

    id_bovin = models.ForeignKey(
        'bovins.Bovins',
        models.DO_NOTHING,
        db_column='id_bovin',
        related_name='dossiers_sanitaires'
    )

    date_consultation = models.DateField()

    # Contenu médical chiffré avec AES-256-GCM.
    donnees_chiffrees = models.TextField()

    created_at = models.DateTimeField(
        blank=True,
        null=True
    )

    updated_at = models.DateTimeField(
        blank=True,
        null=True
    )

    class Meta:
        managed = False
        db_table = 'dossiers_sanitaires'

    def __str__(self):
        return f"Dossier sanitaire {self.id_dossier_sanitaire}"