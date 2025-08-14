<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class TemplateServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Composer pour le template admin
        View::composer('admin.template', function ($view) {
            // S'assurer que $event et $epreuves existent toujours
            if (!$view->offsetExists('event')) {
                $view->with('event', null);
            }

            if (!$view->offsetExists('epreuves')) {
                $view->with('epreuves', collect());
            }
        });

        // Composer pour les templates organisateur
        View::composer(['organisateur.template', 'organisateur.home'], function ($view) {
            if (auth()->check() && auth()->user()->role === 'organisateur') {
                $user = auth()->user();

                // Récupérer tous les événements de l'organisateur avec leurs épreuves
                $organisateurEvents = \App\Models\Event::where('user_id', $user->id)
                    ->with('epreuves')
                    ->get();

                $view->with('organisateurEvents', $organisateurEvents);
            } else {
                $view->with('organisateurEvents', collect());
            }
        });
    }
}
