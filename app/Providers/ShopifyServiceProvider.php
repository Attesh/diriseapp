<?php

namespace App\Providers;

use Shopify\Context;
use Shopify\Auth\FileSessionStorage;
use Illuminate\Support\ServiceProvider;

class ShopifyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $sessionPath = storage_path('app/shopify_sessions');

        if (!file_exists($sessionPath)) {
            mkdir($sessionPath, 0755, true); // Create the directory if it doesn't exist
        }

        Context::initialize(
            apiKey: config('shopify.api_key'),
            apiSecretKey: config('shopify.api_secret'),
            scopes: explode(',', config('shopify.scopes')),
            // hostName: parse_url(config('shopify.redirect_uri'), PHP_URL_HOST),
            hostName: parse_url("http://localhost/", PHP_URL_HOST),
            sessionStorage: new FileSessionStorage($sessionPath),
            isEmbeddedApp: false
        );
    }
}
