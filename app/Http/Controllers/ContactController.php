<?php

namespace App\Http\Controllers;

use App\Services\TokenService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(
        private TokenService $tokenService
    ) {}

    // Revoke portal access for a contact
    public function revoquerAcces(int $id)
    {
        $this->tokenService->revoquer($id);
        return back()->with('success', 'Accès client désactivé.');
    }
}
