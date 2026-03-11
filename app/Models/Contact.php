<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table      = 'contacts';
    protected $primaryKey = 'id_contact';
    public $timestamps    = false;

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
    ];

    // Relation : has many RendezVous
    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class, 'id_contact', 'id_contact');
    }

    // Relation : has one active access token
    public function accessToken()
    {
        return $this->hasOne(ClientAccesToken::class, 'id_contact', 'id_contact')
                    ->where('is_active', true);
    }
}
