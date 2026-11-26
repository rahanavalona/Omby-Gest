<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bovin extends Model
{
    protected $primaryKey = 'id_bovin';

    protected $fillable = [
        'id_exploitation',
        'id_race',
        'origine',
        'id_mere',
        'id_pere',
        'id_velage',
        'numero_identification',
        'nom',
        'sexe',
        'date_naissance',
        'robe',
        'photo',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
        ];
    }

    /**
     * Exploitation à laquelle appartient le bovin.
     */
    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(
            Exploitation::class,
            'id_exploitation',
            'id_exploitation'
        );
    }

    /**
     * Race du bovin.
     */
    public function race(): BelongsTo
    {
        return $this->belongsTo(
            Race::class,
            'id_race',
            'id_race'
        );
    }

    /**
     * Mère du bovin.
     */
    public function mere(): BelongsTo
    {
        return $this->belongsTo(
            Bovin::class,
            'id_mere',
            'id_bovin'
        );
    }

    /**
     * Père du bovin.
     */
    public function pere(): BelongsTo
    {
        return $this->belongsTo(
            Bovin::class,
            'id_pere',
            'id_bovin'
        );
    }

    /**
     * Vêlage dont le bovin est issu.
     */
    public function velage(): BelongsTo
    {
        return $this->belongsTo(
            Velage::class,
            'id_velage',
            'id_velage'
        );
    }

    /**
     * Veaux dont ce bovin est la mère.
     */
    public function veauxCommeMere(): HasMany
    {
        return $this->hasMany(
            Bovin::class,
            'id_mere',
            'id_bovin'
        );
    }

    /**
     * Veaux dont ce bovin est le père.
     */
    public function veauxCommePere(): HasMany
    {
        return $this->hasMany(
            Bovin::class,
            'id_pere',
            'id_bovin'
        );
    }

    /**
     * Historique des affectations du bovin.
     */
    public function affectations(): HasMany
    {
        return $this->hasMany(
            AffectationBovin::class,
            'id_bovin',
            'id_bovin'
        );
    }

    /**
     * Historique des vaccinations.
     */
    public function vaccinations(): HasMany
    {
        return $this->hasMany(
            Vaccination::class,
            'id_bovin',
            'id_bovin'
        );
    }

    /**
     * Historique des productions laitières.
     */
    public function productionsLait(): HasMany
    {
        return $this->hasMany(
            ProductionLait::class,
            'id_bovin',
            'id_bovin'
        );
    }
    public function reproductionsFemelle(): HasMany
    {
        return $this->hasMany(
            Reproduction::class,
            'id_femelle',
            'id_bovin'
        );
    }

    public function reproductionsMale(): HasMany
    {
        return $this->hasMany(
            Reproduction::class,
            'id_male',
            'id_bovin'
        );
    }
}
