@props([
    'title' => 'Sei sicuro?',
    'message' => 'Questa azione non può essere annullata.',
    'confirmLabel' => 'Elimina',
    'cancelLabel' => 'Annulla',
])

@php
    $modalId = 'confirm-' . uniqid();
@endphp

<div x-data="{ open:false }">

    {{-- TRIGGER --}}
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
        class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
        style="z-index:9999; background: rgba(0,0,0,.6); backdrop-filter: blur(6px);"
        @keydown.escape.window="open=false"
    >
        {{-- CARD --}}
        <div
            class="card shadow-lg border rounded-4"
            style="max-width:420px; width:92%; background: var(--bg-surface); border-color:var(--border-soft); color:var(--text-primary);"
            @click.outside="open=false"
        >
            <div class="card-body text-center">

                {{-- TITOLO --}}
                <h5 class="fw-bold mb-2">{{ $title }}</h5>

                {{-- TESTO --}}
                <p class="text-muted mb-4">{{ $message }}</p>

                {{-- BOTTONI --}}
                <button class="btn btn-secondary me-2" @click="open=false">
                    {{ $cancelLabel }}
                </button>

                <button class="btn btn-danger" @click="$root.closest('form')?.submit()">
                    {{ $confirmLabel }}
                </button>

            </div>
        </div>
    </div>
</div>
