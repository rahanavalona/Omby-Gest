<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nom','prenom', 'email', 'password','actif'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif'=>'boolean',
        ];
    }
    public function exploitations(): BelongsToMany
{
    return $this->belongsToMany(
        Exploitation::class,
        'exploitation_user',
        'id_user',
        'id_exploitation'
    )
    ->withPivot('role', 'date_attribution')
    ->withTimestamps();
}

    public function vaccinations(): HasMany
    {
        return $this->hasMany(
            Vaccination::class,
            'id_user',
            'id_user'
        );
    }

    public function productionsLait(): HasMany
    {
        return $this->hasMany(
            ProductionLait::class,
            'id_user',
            'id_user'
        );
    }
}
