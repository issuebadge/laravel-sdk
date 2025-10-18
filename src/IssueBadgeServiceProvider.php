<?php

namespace IssueBadge\Laravel;

use Illuminate\Support\ServiceProvider;
use IssueBadge\Laravel\Http\Client;
use IssueBadge\Laravel\Console\Commands\ValidateKeyCommand;
use IssueBadge\Laravel\Console\Commands\ListBadgesCommand;
use IssueBadge\Laravel\Console\Commands\IssueBadgeCommand;

class IssueBadgeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/issuebadge.php', 'issuebadge'
        );

        $this->app->singleton('issuebadge', function ($app) {
            $config = $app->make('config')->get('issuebadge');
            
            return new Client(
                apiKey: $config['api_key'] ?? '',
                baseUrl: $config['base_url'] ?? null,
                timeout: $config['timeout'] ?? 30
            );
        });

        $this->app->alias('issuebadge', Client::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/issuebadge.php' => config_path('issuebadge.php'),
            ], 'issuebadge-config');

            $this->commands([
                ValidateKeyCommand::class,
                ListBadgesCommand::class,
                IssueBadgeCommand::class,
            ]);
        }
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return ['issuebadge', Client::class];
    }
}