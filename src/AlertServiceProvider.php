<?php

namespace Vanni\LaravelPureAlert;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Vanni\LaravelPureAlert\Services\AlertService;

class AlertServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Merge default config
        $this->mergeConfigFrom(
            __DIR__.'/../config/alert.php',
            'alert'
        );

        // Service binding
        $this->app->singleton(AlertService::class);
    }


    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

        /*
        |--------------------------------------------------------------------------
        | Share theme mode globally
        |--------------------------------------------------------------------------
        */
        $mode = strtolower(config('alert.mode', 'auto'));

        if (in_array($mode, ['light', 'dark'])) {
            View::share('alertMode', $mode);
        } else {
            View::share('alertMode', 'auto');
        }

        /*
        |--------------------------------------------------------------------------
        | Publishable Resources
        |--------------------------------------------------------------------------
        */

        // Config → config/alert.php
        $this->publishes([
            __DIR__.'/../config/alert.php' => config_path('alert.php'),
        ], 'alert-config');

        // CSS → public/vendor/laravel-pure-alert/alert.css
        $this->publishes([
            __DIR__.'/../resources/css/alert.css' =>
                public_path('vendor/laravel-pure-alert/alert.css'),
        ], 'alert-css');


        /*
        |--------------------------------------------------------------------------
        | Views
        |--------------------------------------------------------------------------
        */
        $this->loadViewsFrom(
            __DIR__.'/../resources/views',
            'alert'
        );


        /*
        |--------------------------------------------------------------------------
        | Share theme mode with all views
        |--------------------------------------------------------------------------
        */
        $mode = strtolower(config('alert.mode', 'auto'));

        View::share('alertMode', in_array($mode, ['light','dark']) ? $mode : 'auto');


        /*
        |--------------------------------------------------------------------------
        | Optional CSS auto-load
        |--------------------------------------------------------------------------
        */
        if (config('alert.load_css')) {

            View::composer('*', function ($view) {
                $view->getFactory()->startPush(
                    'styles',
                    '<link rel="stylesheet" href="'.asset('vendor/laravel-pure-alert/alert.css').'" />'
                );
            });
        }


        /*
        |--------------------------------------------------------------------------
        | Component Namespace
        |--------------------------------------------------------------------------
        |
        | Usage:
        |   <x-alert::tailwind.alert />
        |   <x-alert::bootstrap.alert />
        |
        */
        Blade::componentNamespace(
            'Vanni\\LaravelPureAlert\\View\\Components',
            'alert'
        );
    }
}
