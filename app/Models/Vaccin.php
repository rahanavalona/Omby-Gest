<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vaccin extends Model
{
    protected $primaryKey = 'id_vaccin';

    protected $fillable = [
        'nom',
        'maladie_cible',
        'description',
        'laboratoire',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    /**
     * Historique des vaccinations utilisant ce vaccin.
     */
    public function vaccinations(): HasMany
    {
        return $this->hasMany(
            Vaccination::class,
            'id_vaccin',
            'id_vaccin'
        );
    }
}
