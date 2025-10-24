<?php

namespace Webkul\Rentals\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Routing\Router;

class RentalsServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(Router $router)
    {
        // Carrega as rotas do pacote
        $this->loadRoutesFrom(__DIR__ . '/../Routes/web.php');

        // Carrega as views do pacote, permitindo que sejam sobrescritas
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'rentals');

        // Carrega as traduções do pacote
        $this->loadTranslationsFrom(__DIR__ . '/../Resources/lang', 'rentals');

        // Você pode adicionar ouvintes de eventos aqui, se necessário
        // Event::listen('...', '...');
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        // Você pode registrar configurações aqui, se necessário
        // $this->mergeConfigFrom(
        //     dirname(__DIR__) . '/Config/system.php', 'core'
        // );
    }
}
