<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Cashdesk\CashdeskApiClient;

class CashdeskApiServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(CashdeskApiClient::class, function ($app) {
            // Récupérer les identifiants depuis le fichier .env
            $config = [
                'hash' => env('XBET_HASH'),
                'cashierpass' => env('XBET_CASHIER_PASS'),
                'login' => env('XBET_LOGIN'),
                'cashdeskid' => env('XBET_CASHDESK_ID'),
            ];
            
            // Retourner l'instance configurée
            return new CashdeskApiClient($config);
        });
    }

    public function boot()
    {
        //
    }
}
