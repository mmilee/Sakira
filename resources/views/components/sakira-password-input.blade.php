@props(['id', 'name', 'autocomplete' => 'current-password'])

<div class="sakira-password-field">
    <input id="{{ $id }}" type="password" name="{{ $name }}" required autocomplete="{{ $autocomplete }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
    <button type="button" class="sakira-password-toggle" data-password-toggle
        aria-controls="{{ $id }}" aria-pressed="false" aria-label="Tampilkan kata sandi" hidden>
        <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7">
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
            <circle cx="12" cy="12" r="3" />
            <path data-password-slash d="m3 3 18 18" hidden />
        </svg>
        <span data-password-label>Tampilkan</span>
    </button>
</div>
