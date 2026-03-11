{{-- Note Item Partial — Shows shared/private badge and client indicator --}}
{{-- Usage: @include('notes._note_item', ['note' => $note]) --}}

<div class="note {{ $note->estPartagee() ? 'note-shared' : 'note-private' }}"
     style="padding: 12px 16px; margin-bottom: 12px; border-left: 3px solid {{ $note->estPartagee() ? '#3490dc' : '#e5e7eb' }}; background: #fafafa; border-radius: 0 6px 6px 0;">

    <div style="margin-bottom: 8px;">
        @if($note->estPartagee())
            <span style="display: inline-block; padding: 2px 8px; background: #dbeafe; color: #1e40af; border-radius: 10px; font-size: 11px; font-weight: 500;">
                Partagée
            </span>
        @else
            <span style="display: inline-block; padding: 2px 8px; background: #f3f4f6; color: #6b7280; border-radius: 10px; font-size: 11px; font-weight: 500;">
                Privée
            </span>
        @endif

        @if($note->estDuClient())
            <span style="display: inline-block; padding: 2px 8px; background: #d1fae5; color: #065f46; border-radius: 10px; font-size: 11px; font-weight: 500; margin-left: 4px;">
                Client
            </span>
        @endif
    </div>

    <p style="margin: 0; color: #1f2937;">{{ $note->contenu }}</p>
    <small style="color: #9ca3af; display: block; margin-top: 6px;">{{ $note->date_creation->format('d/m/Y H:i') }}</small>
</div>
