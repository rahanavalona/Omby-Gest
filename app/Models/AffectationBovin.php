<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffectationBovin extends Model
{
    protected $primaryKey = 'id_affectation_bovin';

    protected $fillable = [
        'id_bovin',
        'id_unite_production',
        'date_debut',
        'date_fin',
        'motif',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
        ];
    }

    /**
     * Bovin concerné par cette affectation.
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
     * Unité de production concernée.
     */
    public function uniteProduction(): BelongsTo
    {
        return $this->belongsTo(
            UniteProduction::class,
            'id_unite_production',
            'id_unite_production'
        );
    }
}
