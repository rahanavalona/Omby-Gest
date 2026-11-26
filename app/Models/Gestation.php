<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Gestation extends Model
{
    protected $primaryKey = 'id_gestation';

    protected $fillable = [
        'id_reproduction',
        'date_confirmation',
        'date_prevue_velage',
        'date_fin',
        'statut',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'date_confirmation' => 'date',
            'date_prevue_velage' => 'date',
            'date_fin' => 'date',
        ];
    }

    /**
     * Reproduction à l'origine de la gestation.
     */
    public function reproduction(): BelongsTo
    {
        return $this->belongsTo(
            Reproduction::class,
            'id_reproduction',
            'id_reproduction'
        );
    }

    /**
     * Vêlage associé à cette gestation.
     */
    public function velage(): HasOne
    {
        return $this->hasOne(
            Velage::class,
            'id_gestation',
            'id_gestation'
        );
    }
    public function bovins(): HasMany
    {
        return $this->hasMany(
            Bovin::class,
            'id_exploitation',
            'id_exploitation'
        );
    }   
}
