<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategorieService extends Model
{
    use HasFactory;
    protected $table = 'categorie_services'; // Spécifie le nom de la table

    protected $fillable = ['nomCat'];
    protected $primaryKey = 'idCatServ';
}
