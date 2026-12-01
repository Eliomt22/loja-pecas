<?php

namespace App\Providers;

use App\Models\Peca;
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
        // Interface e mensagens em português
        app()->setLocale('pt');

        // Destaque aleatório: escolhe uma peça nova em cada carregamento
        View::composer('components.destaque', function ($view) {
            $view->with('destaque', Peca::with('categoria')->inRandomOrder()->first());
        });
    }
}
