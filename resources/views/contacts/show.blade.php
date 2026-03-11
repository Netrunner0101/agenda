{{-- Contact Detail Page — Portal Access Section --}}
{{-- This partial should be included in the existing contact detail view --}}

<!-- Portal Access Section -->
<div class="portal-status" style="margin-top: 20px; padding: 16px; background: #f8f9fa; border-radius: 8px;">
    <h4 style="margin-bottom: 12px; color: #2d3748;">Accès Portail Client</h4>

    @if($contact->accessToken)
        <div style="display: flex; align-items: center; gap: 12px;">
            <span class="badge badge-green" style="display: inline-block; padding: 4px 12px; background: #d1fae5; color: #065f46; border-radius: 12px; font-size: 13px;">
                Accès portail : Actif
            </span>
            <form method="POST" action="/contacts/{{ $contact->id_contact }}/revoquer" style="display: inline;">
                @csrf
                <button type="submit"
                        onclick="return confirm('Révoquer l\'accès du client au portail ?')"
                        style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: 13px;">
                    Révoquer l'accès
                </button>
            </form>
        </div>
    @else
        <div style="display: flex; align-items: center; gap: 12px;">
            <span class="badge badge-grey" style="display: inline-block; padding: 4px 12px; background: #f3f4f6; color: #6b7280; border-radius: 12px; font-size: 13px;">
                Accès portail : Inactif
            </span>
            <small style="color: #9ca3af;">Sera activé au prochain envoi d'email</small>
        </div>
    @endif
</div>
