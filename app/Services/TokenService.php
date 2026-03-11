<?php

namespace App\Services;

use App\Models\ClientAccesToken;
use App\Models\Contact;

class TokenService
{
    // Validate a token and return the Contact or null
    public function valider(string $token): ?Contact
    {
        $record = ClientAccesToken::where('token', $token)
                                  ->where('is_active', true)
                                  ->with('contact')
                                  ->first();

        return $record?->contact;
    }

    // Get or create a token for a contact, return the token string
    public function getOrCreateToken(int $idContact): string
    {
        $record = ClientAccesToken::getOrCreateForContact($idContact);
        return $record->token;
    }

    // Revoke all active tokens for a contact
    public function revoquer(int $idContact): void
    {
        ClientAccesToken::where('id_contact', $idContact)
                        ->where('is_active', true)
                        ->update(['is_active' => false]);
    }
}
