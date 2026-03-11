<?php

namespace App\Http\Controllers;

use App\Models\RendezVous;
use App\Models\Contact;
use App\Services\TokenService;
use App\Mail\RendezVousMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RendezVousController extends Controller
{
    public function __construct(
        private TokenService $tokenService
    ) {}

    // UC3E : Send email with portal link
    public function sendMail(int $id)
    {
        $rendezVous = RendezVous::with('contact')->findOrFail($id);
        $contact    = $rendezVous->contact;

        // Generate or retrieve token for the contact
        $token      = $this->tokenService->getOrCreateToken($contact->id_contact);
        $portalLink = route('portal.index', ['token' => $token]);

        // Send email with portal link
        Mail::to($contact->email)->send(new RendezVousMail($rendezVous, $portalLink));

        return back()->with('success', 'Email envoyé avec le lien du portail.');
    }
}
