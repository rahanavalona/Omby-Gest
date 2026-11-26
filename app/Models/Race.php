<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Race extends Model
{
    protected  $primaryKey ='id_race';
    protected $fillable = [
        'nom',
        'description',
        'origine'
    ];
      public function bovins(): HasMany{
        return $this->hasMany(
            Bovin::class,
            'id_race',
            'id_race'
        );
    }
}
