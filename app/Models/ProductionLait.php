<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionLait extends Model
{
    protected $primaryKey = 'id_production_lait';

    protected $fillable = [
        'id_bovin',
        'id_user',
        'date_production',
        'periode',
        'quantite_litres',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'date_production' => 'date',
            'quantite_litres' => 'decimal:2',
        ];
    }

    /**
     * Bovin ayant produit le lait.
     */
    public function bovin(): BelongsTo
    {
        return $this->belongsTo(
            Bovin::class,
            'id_bovin',
            'id_bovin'
        );
    }

    /**
     * Utilisateur ayant enregistré la production.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }
}
