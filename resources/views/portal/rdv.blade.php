@extends('layouts.portal')

@section('title', 'Mon rendez-vous — Pro Contact')

@section('content')
    <h2 style="margin-bottom: 20px; color: #2d3748;">
        Bonjour {{ $contact->prenom }} {{ $contact->nom }}
    </h2>

    @if($rdv)
        <!-- RDV Details Card -->
        <div class="card">
            <div class="card-title">Détails du rendez-vous</div>

            <div class="detail-row">
                <span class="detail-label">Date</span>
                <span class="detail-value">{{ $rdv->date_heure->format('d/m/Y') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Heure</span>
                <span class="detail-value">{{ $rdv->date_heure->format('H:i') }}</span>
            </div>
            @if($rdv->activite)
                <div class="detail-row">
                    <span class="detail-label">Activité</span>
                    <span class="detail-value">{{ $rdv->activite->nom }}</span>
                </div>
            @endif
            @if($rdv->lieu)
                <div class="detail-row">
                    <span class="detail-label">Lieu</span>
                    <span class="detail-value">{{ $rdv->lieu }}</span>
                </div>
            @endif
            @if($rdv->statut)
                <div class="detail-row">
                    <span class="detail-label">Statut</span>
                    <span class="detail-value">
                        <span class="badge badge-blue">{{ ucfirst($rdv->statut) }}</span>
                    </span>
                </div>
            @endif
        </div>

        <!-- Shared Notes -->
        <div class="card">
            <div class="card-title">Notes partagées</div>

            @forelse($rdv->notesPartagees as $note)
                <div class="note-item {{ $note->estDuClient() ? 'note-client' : 'note-pro' }}">
                    <div>
                        @if($note->estDuClient())
                            <span class="badge badge-green">Vous</span>
                        @else
                            <span class="badge badge-blue">Professionnel</span>
                        @endif
                    </div>
                    <p style="margin-top: 8px;">{{ $note->contenu }}</p>
                    <div class="note-meta">{{ $note->date_creation->format('d/m/Y H:i') }}</div>
                </div>
            @empty
                <p style="color: #9ca3af;">Aucune note partagée pour ce rendez-vous.</p>
            @endforelse
        </div>

        <!-- Add Note Form -->
        <div class="card">
            <div class="card-title">Ajouter une note</div>

            <form method="POST" action="{{ route('portal.note.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="id_rendezVous" value="{{ $rdv->id_rendezVous }}">

                <textarea name="contenu"
                          placeholder="Écrivez votre note ici..."
                          maxlength="2000"
                          required>{{ old('contenu') }}</textarea>

                @error('contenu')
                    <p style="color: #dc2626; font-size: 13px; margin-top: 4px;">{{ $message }}</p>
                @enderror

                <div style="margin-top: 12px; text-align: right;">
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </div>
            </form>
        </div>
    @else
        <div class="card">
            <p style="color: #9ca3af;">Aucun rendez-vous trouvé.</p>
        </div>
    @endif

    <!-- Link to all notes -->
    <div style="text-align: center; margin-top: 20px;">
        <a href="{{ route('portal.notes', ['token' => $token]) }}" class="btn btn-primary">
            Voir toutes mes notes
        </a>
    </div>
@endsection
