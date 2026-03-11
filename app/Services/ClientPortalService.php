<?php

namespace App\Services;

use App\Models\Note;
use App\Models\RendezVous;
use App\Models\Contact;

class ClientPortalService
{
    // Get the most recent RDV for a contact
    public function getDernierRendezVous(int $idContact): ?RendezVous
    {
        return RendezVous::where('id_contact', $idContact)
                         ->orderBy('date_heure', 'desc')
                         ->with(['notesPartagees', 'activite'])
                         ->first();
    }

    // Get a specific RDV — only if it belongs to this contact
    public function getRendezVous(int $idRdv, int $idContact): ?RendezVous
    {
        return RendezVous::where('id_rendezVous', $idRdv)
                         ->where('id_contact', $idContact)
                         ->with(['notesPartagees', 'activite'])
                         ->first();
    }

    // Get ALL shared notes for a contact, grouped by RDV
    public function getToutesNotesPartagees(int $idContact): \Illuminate\Support\Collection
    {
        return Note::whereHas('rendezVous', function ($q) use ($idContact) {
                        $q->where('id_contact', $idContact);
                    })
                   ->where('type_note', 'partagee')
                   ->with(['rendezVous.activite'])
                   ->orderBy('date_creation', 'desc')
                   ->get()
                   ->groupBy('id_rendezVous');
    }

    // Add a note from the client
    public function ajouterNote(int $idRdv, int $idContact, string $contenu): Note
    {
        // Security : verify the RDV belongs to this contact
        $rdv = RendezVous::where('id_rendezVous', $idRdv)
                         ->where('id_contact', $idContact)
                         ->firstOrFail();

        return Note::create([
            'id_rendezVous' => $rdv->id_rendezVous,
            'contenu'       => strip_tags(trim($contenu)),
            'type_note'     => 'partagee',
            'auteur'        => 'client',
            'date_creation' => now(),
        ]);
    }
}
