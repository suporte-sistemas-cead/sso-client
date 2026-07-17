<?php

namespace UnimontesCead\SsoClient;

use GuzzleHttp\Client as HttpClient;
use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Contracts\Factory as SocialiteFactory;
use UnimontesCead\SsoClient\Socialite\SsoProvider;

class SsoClientServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/sso.php', 'sso');

        $this->app->singleton(SsoSyncClient::class, fn ($app) => new SsoSyncClient(new HttpClient([
            'base_uri' => rtrim((string) $app['config']['sso']['base_url'], '/').'/',
            'timeout' => 10,
        ])));
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/sso.php' => config_path('sso.php'),
        ], 'sso-config');

        $this->app->make(SocialiteFactory::class)->extend('sso', function ($app) {
            $config = $app['config']['sso'];

            return new SsoProvider(
                $app['request'],
                $config['client_id'],
                $config['client_secret'],
                $config['redirect'] ?: route('sso.callback'),
            );
        });

        if (config('sso.routes.enabled', true)) {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        }
    }
}
