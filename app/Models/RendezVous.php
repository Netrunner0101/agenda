<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $table      = 'rendez_vous';
    protected $primaryKey = 'id_rendezVous';
    public $timestamps    = false;

    protected $fillable = [
        'id_contact',
        'id_activite',
        'date_heure',
        'statut',
        'lieu',
    ];

    protected $casts = [
        'date_heure' => 'datetime',
    ];

    // Relation : belongs to Contact
    public function contact()
    {
        return $this->belongsTo(Contact::class, 'id_contact', 'id_contact');
    }

    // Relation : belongs to Activite
    public function activite()
    {
        return $this->belongsTo(Activite::class, 'id_activite', 'id_activite');
    }

    // Relation : has many Notes
    public function notes()
    {
        return $this->hasMany(Note::class, 'id_rendezVous', 'id_rendezVous');
    }

    // Relation : shared notes only
    public function notesPartagees()
    {
        return $this->hasMany(Note::class, 'id_rendezVous', 'id_rendezVous')
                    ->where('type_note', 'partagee')
                    ->orderBy('date_creation', 'asc');
    }
}
