
from django.db import models


class ProductionsLait(models.Model):
    id_production_lait = models.BigAutoField(primary_key=True)

    id_bovin = models.ForeignKey(
        'bovins.Bovins',
        models.DO_NOTHING,
        db_column='id_bovin'
    )

    id_user = models.ForeignKey(
        'utilisateurs.Users',
        models.DO_NOTHING,
        db_column='id_user',
        blank=True,
        null=True
    )

    date_production = models.DateField()
    periode = models.CharField(max_length=5)
    quantite_litres = models.DecimalField(max_digits=8, decimal_places=2)
    observation = models.TextField(blank=True, null=True)
    created_at = models.DateTimeField(blank=True, null=True)
    updated_at = models.DateTimeField(blank=True, null=True)

    class Meta:
        managed = False
        db_table = 'productions_lait'
        unique_together = (
            ('id_bovin', 'date_production', 'periode'),
        )

    def __str__(self):
        return f"{self.date_production} - {self.quantite_litres} L"
