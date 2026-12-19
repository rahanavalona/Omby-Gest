
from django.db import models


class Intrant(models.Model):
    id_intrant = models.BigAutoField(primary_key=True)
    id_exploitation = models.ForeignKey(
        "exploitations.Exploitations",
        on_delete=models.DO_NOTHING,
        db_column="id_exploitation",
        related_name="intrants"
    )
    nom = models.CharField(max_length=150)
    categorie = models.CharField(max_length=100)
    unite_mesure = models.CharField(max_length=30)
    description = models.TextField(null=True, blank=True)
    actif = models.BooleanField(default=True)
    created_at = models.DateTimeField(null=True, blank=True)
    updated_at = models.DateTimeField(null=True, blank=True)

    class Meta:
        managed = False
        db_table = "intrants"
        unique_together = (("id_exploitation", "nom"),)

    def __str__(self):
        return self.nom


class Stock(models.Model):
    id_stock = models.BigAutoField(primary_key=True)
    id_exploitation = models.ForeignKey(
        "exploitations.Exploitations",
        on_delete=models.DO_NOTHING,
        db_column="id_exploitation",
        related_name="stocks"
    )
    id_intrant = models.ForeignKey(
        Intrant,
        on_delete=models.DO_NOTHING,
        db_column="id_intrant",
        related_name="stocks"
    )
    quantite = models.DecimalField(max_digits=12, decimal_places=3, default=0)
    seuil_alerte = models.DecimalField(max_digits=12, decimal_places=3, default=0)
    created_at = models.DateTimeField(null=True, blank=True)
    updated_at = models.DateTimeField(null=True, blank=True)

    class Meta:
        managed = False
        db_table = "stocks"
        unique_together = (("id_exploitation", "id_intrant"),)

    def __str__(self):
        return f"{self.id_intrant.nom} : {self.quantite}"


class MouvementStock(models.Model):
    TYPES_MOUVEMENT = [
        ("ENTREE", "Entrée"),
        ("SORTIE", "Sortie"),
        ("AJUSTEMENT", "Ajustement"),
    ]

    id_mouvement = models.BigAutoField(primary_key=True)
    id_exploitation = models.ForeignKey(
        "exploitations.Exploitations",
        on_delete=models.DO_NOTHING,
        db_column="id_exploitation",
        related_name="mouvements_stock"
    )
    id_stock = models.ForeignKey(
        Stock,
        on_delete=models.DO_NOTHING,
        db_column="id_stock",
        related_name="mouvements"
    )
    id_user = models.ForeignKey(
        "utilisateurs.Users",
        on_delete=models.SET_NULL,
        db_column="id_user",
        null=True,
        blank=True,
        related_name="mouvements_stock"
    )
    type_mouvement = models.CharField(max_length=20, choices=TYPES_MOUVEMENT)
    quantite = models.DecimalField(max_digits=12, decimal_places=3)
    motif = models.CharField(max_length=255)
    date_mouvement = models.DateTimeField()
    created_at = models.DateTimeField(null=True, blank=True)
    updated_at = models.DateTimeField(null=True, blank=True)

    class Meta:
        managed = False
        db_table = "mouvements_stock"
        ordering = ["-date_mouvement"]

    def __str__(self):
        return f"{self.type_mouvement} - {self.quantite}"

