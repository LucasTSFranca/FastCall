<?php

namespace App\Providers;

use App\Models\QueueCall;
use App\Models\RestaurantTable;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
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
        Route::model('table', RestaurantTable::class);
        Route::model('call', QueueCall::class);

        // A pré-visualização Base44 serve a aplicação atrás de um proxy HTTPS.
        // Fixar a raiz e o esquema das URLs garante que assets e formulários
        // usem o domínio público correto. Fora do modo de pré-visualização
        // (variável ausente ou diferente de "1") nada é alterado.
        if (env('BASE44_PREVIEW_MODE') === '1' && env('APP_URL')) {
            URL::forceRootUrl(env('APP_URL'));
            URL::forceScheme('https');
        }
    }
}
