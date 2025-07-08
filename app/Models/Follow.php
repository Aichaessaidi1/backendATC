<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    use HasFactory;

    // Indique que cette table ne possède pas de clé primaire auto-incrémentée mais plutôt un ID.
    protected $primaryKey = 'id';

    // Les attributs qui peuvent être assignés en masse
    protected $fillable = [
        'user_id', 
        'journalist_id',
    ];

    // Relation avec le modèle User (lecteur qui suit un journaliste)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relation avec le modèle User (journaliste suivi par un lecteur)
    public function journalist()
    {
        return $this->belongsTo(User::class, 'journalist_id');
    }
}
