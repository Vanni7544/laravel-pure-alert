@props([
    'title' => 'Sei sicuro?',
    'message' => 'Questa azione non può essere annullata.',
    'confirmLabel' => 'Elimina',
    'cancelLabel' => 'Annulla',
    'color' => 'danger',
])

@php
    // Evita ID duplicati se più modali sono presenti nella stessa pagina
    $modalId = 'confirm-' . uniqid();
@endphp

<div x-data="{ open:false }">

    {{-- TRIGGER BUTTON --}}
    <button
        type="button"
        @click="open = true"
        {{ $attributes }}
    >
        {{ $slot }}
    </button>

    {{-- OVERLAY --}}
    <div
        x-show="open"
        x-transition.opacity
        id="{{ $modalId }}"
        class="alert-overlay"
        @keydown.escape.window="open=false"
    >
        {{-- MODAL --}}
        <div
            class="alert-modal"
            x-show="open"
            x-transition.scale
            @click.outside="open=false"
        >
            {{-- ICONA --}}
            <div class="alert-icon alert-{{ $color }}">
                @if($color==='danger') ✖
                @elseif($color==='warning') ⚠
                @elseif($color==='success') ✔
                @else ℹ
                @endif
            </div>

            {{-- TITOLO --}}
            <div class="alert-title">{{ $title }}</div>

            {{-- TESTO --}}
            <div class="alert-message">{{ $message }}</div>

            {{-- AZIONI --}}
            <div class="alert-actions">

                <button
                    class="alert-button alert-button-muted"
                    @click="open=false"
                >
                    {{ $cancelLabel }}
                </button>

                <button
                    class="alert-button alert-button-danger"
                    @click="$root.closest('form')?.submit()"
                >
                    {{ $confirmLabel }}
                </button>

            </div>
        </div>
    </div>
</div>
