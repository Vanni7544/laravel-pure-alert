@if(config('alert.load_css') ?? false)
    <link rel="stylesheet" href="{{ asset('vendor/laravel-pure-alert/alert.css') }}">
@endif


@if(session('alert'))
    @php($a = session('alert'))

    <div
        class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center"
        style="z-index:9999;"
    >

        {{-- Overlay --}}
        <div
            class="position-absolute top-0 start-0 w-100 h-100"
            style="background: var(--alert-overlay);"
            onclick="this.parentElement.remove()"
        ></div>

        {{-- Dialog --}}
        <div
            class="card shadow-lg border-1 rounded-4 position-relative"
            style="
                max-width: 460px;
                width: 92%;
                background: var(--alert-bg);
                color: var(--alert-text);
                border-color: var(--alert-border);
            "
        >
            <div class="card-body p-4 text-center">

                {{-- ICONA --}}
                <div class="mb-3 d-flex justify-content-center">

                    @if($a['type']==='success')
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:56px;height:56px;
                                    background: var(--alert-success);
                                    color:white;
                                    font-size:28px;">
                            ✔
                        </div>

                    @elseif($a['type']==='warning')
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:56px;height:56px;
                                    background: var(--alert-warning);
                                    color:white;
                                    font-size:28px;">
                            ⚠
                        </div>

                    @elseif($a['type']==='danger')
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:56px;height:56px;
                                    background: var(--alert-danger);
                                    color:white;
                                    font-size:28px;">
                            ✖
                        </div>

                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:56px;height:56px;
                                    background: var(--alert-info);
                                    color:white;
                                    font-size:28px;">
                            ℹ
                        </div>
                    @endif
                </div>

                {{-- TITOLO --}}
                <h5 class="fw-semibold mb-2">
                    {{ $a['title'] }}
