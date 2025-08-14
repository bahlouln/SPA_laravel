<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;




class Utilisateur extends Authenticatable
{
    use HasFactory;
    protected $primaryKey = 'idUtilisateur';

    protected $fillable = [
        'Nom',
        'Prenom',
        'Username',
        'Email',
        'Telephone',
        'Password',
    ];

    protected $hidden = [
        'Password',
    ];
    public function getAuthIdentifierName()
    {
        return 'Username';
    }
    public function getAuthPassword()
{
    return $this->Password;
}

}
