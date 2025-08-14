<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients'; // Nom de la table
    protected $primaryKey = 'idClient'; // Spécifiez la colonne primaire

    protected $fillable = [
        'prenom',
        'nom',
        'telephone',
        'email',
        'genre',
        'adresse',
    ];
}
