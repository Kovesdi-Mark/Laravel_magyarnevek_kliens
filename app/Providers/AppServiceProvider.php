<?php

namespace App\Providers;

use Illuminate\Support\Facades\Http;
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
        Http::macro('api', function(){
            return Http::withHeaders([
                'x-client-id' => config('services.api.client_id'),
                'x-api-key' => config('services.api.api_key')
            ])->baseUrl(config('services.api.base_url'));
        });
    }
}
