<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DemandeAcces extends Model
{
    protected $table = 'demandes_acces';

    protected $primaryKey = 'id_demande';

    protected $fillable = [
        'id_user',
        'id_exploitation',
        'statut',
        'role_attribue',
        'traite_par',
        'date_demande',
        'date_traitement',
    ];

    protected function casts(): array
    {
        return [
            'date_demande' => 'datetime',
            'date_traitement' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function exploitation(): BelongsTo
    {
        return $this->belongsTo(
            Exploitation::class,
            'id_exploitation',
            'id_exploitation'
        );
    }

    public function administrateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traite_par', 'id_user');
    }
}
