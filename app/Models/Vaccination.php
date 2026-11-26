<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vaccination extends Model
{
    protected $primaryKey = 'id_vaccination';

    protected $fillable = [
        'id_bovin',
        'id_vaccin',
        'id_user',
        'date_vaccination',
        'dose',
        'numero_lot',
        'date_prochain_rappel',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'date_vaccination' => 'date',
            'date_prochain_rappel' => 'date',
        ];
    }

    /**
     * Bovin ayant reçu le vaccin.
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
     * Vaccin administré.
     */
    public function vaccin(): BelongsTo
    {
        return $this->belongsTo(
            Vaccin::class,
            'id_vaccin',
            'id_vaccin'
        );
    }

    /**
     * Utilisateur responsable de la vaccination.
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
