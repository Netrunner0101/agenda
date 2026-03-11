@extends('layouts.portal')

@section('title', 'Mes notes — Pro Contact')

@section('content')
    <h2 style="margin-bottom: 20px; color: #2d3748;">
        Mes notes — {{ $contact->prenom }} {{ $contact->nom }}
    </h2>

    @forelse($notes as $idRdv => $groupedNotes)
        @php
            $firstNote = $groupedNotes->first();
            $rdv = $firstNote->rendezVous;
        @endphp

        <div class="card">
            <div class="card-title">
                Rendez-vous du {{ $rdv->date_heure->format('d/m/Y à H:i') }}
                @if($rdv->activite)
                    — {{ $rdv->activite->nom }}
                @endif
            </div>

            @foreach($groupedNotes as $note)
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
            @endforeach

            <div style="margin-top: 12px;">
                <a href="{{ route('portal.rdv', ['id' => $idRdv, 'token' => $token]) }}"
                   style="color: #3490dc; font-size: 14px; text-decoration: none;">
                    Voir ce rendez-vous &rarr;
                </a>
            </div>
        </div>
    @empty
        <div class="card">
            <p style="color: #9ca3af;">Aucune note partagée pour le moment.</p>
        </div>
    @endforelse
@endsection
