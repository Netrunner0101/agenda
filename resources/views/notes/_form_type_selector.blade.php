{{-- Note Type Selector Partial — Add to note creation/edit forms --}}
{{-- Usage: @include('notes._form_type_selector') --}}

<div class="form-group" style="margin-bottom: 16px;">
    <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">Visibilité de la note</label>

    <div style="display: flex; gap: 16px;">
        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px;">
            <input type="radio" name="type_note" value="privee" {{ old('type_note', 'privee') === 'privee' ? 'checked' : '' }}>
            <span style="color: #6b7280;">Privée (moi uniquement)</span>
        </label>

        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px;">
            <input type="radio" name="type_note" value="partagee" {{ old('type_note') === 'partagee' ? 'checked' : '' }}>
            <span style="color: #1e40af;">Partagée (visible par le client)</span>
        </label>
    </div>
</div>
