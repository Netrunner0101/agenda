<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $table      = 'notes';
    protected $primaryKey = 'id_note';
    public $timestamps    = false;

    protected $fillable = [
        'id_rendezVous',
        'contenu',
        'type_note',
        'auteur',
        'date_creation',
    ];

    protected $casts = [
        'date_creation' => 'datetime',
    ];

    // Relation : belongs to RendezVous
    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class, 'id_rendezVous', 'id_rendezVous');
    }

    public function estPartagee(): bool
    {
        return $this->type_note === 'partagee';
    }

    public function estDuClient(): bool
    {
        return $this->auteur === 'client';
    }

    // Scope : only shared notes
    public function scopePartagees($query)
    {
        return $query->where('type_note', 'partagee');
    }
}
