<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $table = 'services'; // Spécifie le nom de la table
    protected $primaryKey = 'idService'; // Spécifie la clé primaire

    protected $fillable = ['nomS', 'idCatServ', 'prix', 'color', 'heure', 'minutes']; // Champs remplissables

    // Définir la relation avec CategorieService
    public function categorieService()
    {
        return $this->belongsTo(CategorieService::class, 'idCatServ');
    }
    public function personnels()
    {
        return $this->hasMany(Personnel::class, 'idService', 'idService');
    }
    public function calendars()
    {
        return $this->hasMany(Calendar::class, 'idService', 'idService');
    }
}
