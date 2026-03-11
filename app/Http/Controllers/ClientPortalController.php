<?php

namespace App\Http\Controllers;

use App\Services\TokenService;
use App\Services\ClientPortalService;
use Illuminate\Http\Request;

class ClientPortalController extends Controller
{
    public function __construct(
        private TokenService        $tokenService,
        private ClientPortalService $portalService
    ) {}

    // UC8A + UC8B : Validate token and show latest RDV
    public function index(Request $request)
    {
        $token   = $request->query('token');
        $contact = $this->tokenService->valider($token);

        if (!$contact) {
            return view('portal.invalid');
        }

        $rdv = $this->portalService->getDernierRendezVous($contact->id_contact);

        return view('portal.rdv', compact('contact', 'rdv', 'token'));
    }

    // Show a specific RDV
    public function showRdv(Request $request, int $id)
    {
        $token   = $request->query('token');
        $contact = $this->tokenService->valider($token);

        if (!$contact) {
            return view('portal.invalid');
        }

        $rdv = $this->portalService->getRendezVous($id, $contact->id_contact);

        if (!$rdv) {
            abort(403, 'Accès refusé.');
        }

        return view('portal.rdv', compact('contact', 'rdv', 'token'));
    }

    // UC8D : All shared notes for this client
    public function allNotes(Request $request)
    {
        $token   = $request->query('token');
        $contact = $this->tokenService->valider($token);

        if (!$contact) {
            return view('portal.invalid');
        }

        $notes = $this->portalService->getToutesNotesPartagees($contact->id_contact);

        return view('portal.notes', compact('contact', 'notes', 'token'));
    }

    // UC8C : Client adds a note
    public function storeNote(Request $request)
    {
        $request->validate([
            'token'         => 'required|string',
            'id_rendezVous' => 'required|integer',
            'contenu'       => 'required|string|min:1|max:2000',
        ]);

        $contact = $this->tokenService->valider($request->token);

        if (!$contact) {
            return response()->json(['error' => 'Token invalide'], 403);
        }

        $note = $this->portalService->ajouterNote(
            $request->id_rendezVous,
            $contact->id_contact,
            $request->contenu
        );

        return back()->with('success', 'Votre note a été ajoutée.');
    }
}
