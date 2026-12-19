from django.db import models


class Campagne(models.Model):
    STATUTS = [
        ("PLANIFIEE", "Planifiée"),
        ("EN_COURS", "En cours"),
        ("TERMINEE", "Terminée"),
        ("ANNULEE", "Annulée"),
    ]

    id_campagne = models.BigAutoField(primary_key=True)

    id_exploitation = models.ForeignKey(
        "exploitations.Exploitations",
        on_delete=models.DO_NOTHING,
        db_column="id_exploitation",
        related_name="campagnes",
    )

    nom = models.CharField(max_length=150)
    description = models.TextField(null=True, blank=True)
    objectif = models.TextField(null=True, blank=True)
    date_debut = models.DateField()
    date_fin = models.DateField(null=True, blank=True)
    statut = models.CharField(
        max_length=20,
        choices=STATUTS,
        default="PLANIFIEE",
    )

    created_at = models.DateTimeField(null=True, blank=True)
    updated_at = models.DateTimeField(null=True, blank=True)

    class Meta:
        managed = False
        db_table = "campagnes"
        ordering = ["-date_debut"]

    def __str__(self):
        return self.nom


class CycleProduction(models.Model):
    TYPES_PRODUCTION = [
        ("LAIT", "Production laitière"),
        ("REPRODUCTION", "Reproduction"),
        ("ENGRAISSEMENT", "Engraissement"),
        ("ELEVAGE", "Élevage"),
        ("AUTRE", "Autre"),
    ]

    STATUTS = [
        ("PLANIFIEE", "Planifiée"),
        ("EN_COURS", "En cours"),
        ("TERMINEE", "Terminée"),
        ("ANNULEE", "Annulée"),
    ]

    id_cycle_production = models.BigAutoField(primary_key=True)

    id_campagne = models.ForeignKey(
        Campagne,
        on_delete=models.DO_NOTHING,
        db_column="id_campagne",
        related_name="cycles",
    )

    nom = models.CharField(max_length=150)
    type_production = models.CharField(
        max_length=20,
        choices=TYPES_PRODUCTION,
        default="AUTRE",
    )
    description = models.TextField(null=True, blank=True)
    date_debut = models.DateField()
    date_fin = models.DateField(null=True, blank=True)
    statut = models.CharField(
        max_length=20,
        choices=STATUTS,
        default="PLANIFIEE",
    )

    created_at = models.DateTimeField(null=True, blank=True)
    updated_at = models.DateTimeField(null=True, blank=True)

    class Meta:
        managed = False
        db_table = "cycles_production"
        ordering = ["-date_debut"]

    def __str__(self):
        return self.nom