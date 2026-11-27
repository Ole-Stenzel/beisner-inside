<?php

namespace App\Providers;

use App\Models\Module;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Rechte zentral: Diese Regeln prüft der Server bei jedem Aufruf.
        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('use-module', fn (User $user, Module $module) => $user->canUseModule($module));

        // Menü und Kopfzeile brauchen auf jeder Seite die freigegebenen Werkzeuge.
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $view->with('navModules', $user?->allowedModules() ?? collect());
        });
    }
}
