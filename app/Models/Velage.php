<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Velage extends Model
{
    protected $primaryKey = 'id_velage';

    protected $fillable = [
        'id_gestation',
        'date_velage',
        'nombre_veaux',
        'type_velage',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'date_velage' => 'date',
            'nombre_veaux' => 'integer',
        ];
    }

    /**
     * Gestation concernée par le vêlage.
     */
    public function gestation(): BelongsTo
    {
        return $this->belongsTo(
            Gestation::class,
            'id_gestation',
            'id_gestation'
        );
    }

    /**
     * Bovins issus de ce vêlage.
     */
    public function bovins(): HasMany
    {
        return $this->hasMany(
            Bovin::class,
            'id_velage',
            'id_velage'
        );
    }
}
