<?php

namespace App\Providers;

use Illuminate\Foundation\Console\ServeCommand;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Sous Windows, « php artisan serve » ne transmet pas le dossier
        // temporaire à PHP, ce qui fait échouer tous les envois de fichiers.
        array_push(ServeCommand::$passthroughVariables, 'TEMP', 'TMP');
    }
}
