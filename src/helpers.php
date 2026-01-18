<?php

use Vanni\LaravelPureAlert\Services\AlertService;

if (! function_exists('alert')) {
    function alert(): AlertService
    {
        return app(AlertService::class);
    }
}
