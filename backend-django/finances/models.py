from django.db import models


class CategorieFinanciere(models.Model):
    TYPES = [
        ("DEPENSE", "Dépense"),
        ("RECETTE", "Recette"),
    ]

    id_categorie_financiere = models.BigAutoField(primary_key=True)

    id_exploitation = models.ForeignKey(
        "exploitations.Exploitations",
        on_delete=models.DO_NOTHING,
        db_column="id_exploitation",
        related_name="categories_financieres",
    )

    nom = models.CharField(max_length=100)
    type = models.CharField(max_length=20, choices=TYPES)
    description = models.TextField(null=True, blank=True)
    actif = models.BooleanField(default=True)

    created_at = models.DateTimeField(null=True, blank=True)
    updated_at = models.DateTimeField(null=True, blank=True)

    class Meta:
        managed = False
        db_table = "categories_financieres"
        ordering = ["nom"]
        unique_together = (("id_exploitation", "nom", "type"),)

    def __str__(self):
        return f"{self.nom} ({self.type})"


class OperationFinanciere(models.Model):
    TYPES = [
        ("DEPENSE", "Dépense"),
        ("RECETTE", "Recette"),
    ]

    id_operation_financiere = models.BigAutoField(primary_key=True)

    id_exploitation = models.ForeignKey(
        "exploitations.Exploitations",
        on_delete=models.DO_NOTHING,
        db_column="id_exploitation",
        related_name="operations_financieres",
    )

    id_categorie_financiere = models.ForeignKey(
        CategorieFinanciere,
        on_delete=models.DO_NOTHING,
        db_column="id_categorie_financiere",
        related_name="operations",
    )

    id_campagne = models.ForeignKey(
        "campagnes.Campagne",
        on_delete=models.DO_NOTHING,
        db_column="id_campagne",
        null=True,
        blank=True,
        related_name="operations_financieres",
    )

    id_cycle_production = models.ForeignKey(
        "campagnes.CycleProduction",
        on_delete=models.DO_NOTHING,
        db_column="id_cycle_production",
        null=True,
        blank=True,
        related_name="operations_financieres",
    )

    id_user = models.ForeignKey(
        "utilisateurs.Users",
        on_delete=models.SET_NULL,
        db_column="id_user",
        null=True,
        blank=True,
        related_name="operations_financieres",
    )

    type = models.CharField(max_length=20, choices=TYPES)
    libelle = models.CharField(max_length=180)
    montant = models.DecimalField(max_digits=14, decimal_places=2)
    date_operation = models.DateField()
    mode_paiement = models.CharField(
        max_length=40,
        null=True,
        blank=True,
    )
    reference = models.CharField(
        max_length=100,
        null=True,
        blank=True,
    )
    observation = models.TextField(null=True, blank=True)

    created_at = models.DateTimeField(null=True, blank=True)
    updated_at = models.DateTimeField(null=True, blank=True)

    class Meta:
        managed = False
        db_table = "operations_financieres"
        ordering = ["-date_operation", "-id_operation_financiere"]

    def __str__(self):
        return f"{self.libelle} - {self.montant}"