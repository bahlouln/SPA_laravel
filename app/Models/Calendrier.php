<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calendrier extends Model
{
    use HasFactory;
    protected $table = 'rendezvous'; // nom de la table
    protected $fillable = ['idService', 'id_personnel','idClient','date_debut','date_fin'];
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function personnel()
    {
        return $this->belongsTo(Personnel::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
