<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personnel extends Model
{
    use HasFactory;
    protected $table = 'personnels'; 

    protected $primaryKey = 'id_personnel'; //  la clé primaire

    protected $fillable = [
        'nom',
        'prenom',
        'idService',
        'email',
        'telephone',
      
    ];
    public function service()
    {
        return $this->belongsTo(Service::class, 'idService','idService');
    }
    public function calendar()
    {
        return $this->hasMany(Calendar::class, 'id_personnel', 'id_personnel');
    }
   

}
