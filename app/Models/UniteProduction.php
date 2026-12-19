<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UniteProduction extends Model
{
    protected $table = 'unites_production';
    protected $primaryKey = 'id_unite_production';

    protected $fillable = [
        'id_exploitation',
        'nom',
        'type',
        'capacite',
        'description',
        'actif',
    ];

    protected function casts():array{
        return[
            'capacite'=>'integer',
            'actif'=>'boolean'
        ];
    }

    public function exploitation():BelongsTo{
        return $this->belongsTo(
            Exploitation::class,
            'id_exploitation',
            'id_exploitation'
        );
    }

    public function affectationsBovins(): HasMany{
        return $this -> hasMany(
            AffectationBovin::class,
            'id_unite_production',
            'id_unite_production'
        );
    }
}

