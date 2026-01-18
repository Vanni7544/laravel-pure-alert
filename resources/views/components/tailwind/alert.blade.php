@if(config('alert.load_css') ?? false)
    <link rel="stylesheet" href="{{ asset('vendor/laravel-pure-alert/alert.css') }}">
@endif


@if(session('alert'))
    @php($a = session('alert'))

    <div
        x-data="{ show:true }"
        x-show="show"
        x-transition.opacity
        class="alert-overlay"
        @keydown.escape.window="show=false"
    >

        <div
            class="alert-modal alert-{{ $a['type'] }}"
            x-show="show"
            x-transition.scale
            @click.outside="show=false"
        >

            {{-- ICONA --}}
            <div class="alert-icon">
                @if($a['type']==='success')
                    ✔
                @elseif($a['type']==='warning')
                    ⚠
                @elseif($a['type']==='danger')
                    ✖
                @else
                    ℹ
                @endif
            </div>

            {{-- TITOLO --}}
            <div class="alert-title">
                {{ $a['title'] }}
            </div>

            {{-- MESSAGGIO --}}
            <div class="alert-message">
                {{ $a['message'] }}
            </div>

            {{-- BOTTONI --}}
            <div class="alert-actions">
                <button
                    class="alert-button alert-button-primary"
                    @click="show=false"
                >
                    OK
                </button>
            </div>

        </div>
    </div>
@endif
