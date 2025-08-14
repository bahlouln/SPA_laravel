<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calendar extends Model
{
    use HasFactory;

    // app/Models/Calendrier.php
public function personnel()
{
    return $this->belongsTo(Personnel::class, 'id_personnel', 'id_personnel');
}

public function client()
{
    return $this->belongsTo(Client::class, 'idClient', 'idClient');
}

public function service()
{
    return $this->belongsTo(Service::class, 'idService', 'idService');
}


}