<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reproduction extends Model
{
    protected $primaryKey = 'id_reproduction';

    protected $fillable = [
        'id_femelle',
        'id_male',
        'date_reproduction',
        'mode_reproduction',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'date_reproduction' => 'date',
        ];
    }

    /**
     * Femelle concernée par la reproduction.
     */
    public function femelle(): BelongsTo
    {
        return $this->belongsTo(
            Bovin::class,
            'id_femelle',
            'id_bovin'
        );
    }

    /**
     * Mâle reproducteur.
     */
    public function male(): BelongsTo
    {
        return $this->belongsTo(
            Bovin::class,
            'id_male',
            'id_bovin'
        );
    }

    /**
     * Gestation issue de cette reproduction.
     */
    public function gestation(): HasOne
    {
        return $this->hasOne(
            Gestation::class,
            'id_reproduction',
            'id_reproduction'
        );
    }
}
