<?php

namespace IssueBadge\Laravel\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use IssueBadge\Laravel\IssueBadgeServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            IssueBadgeServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app)
    {
        return [
            'IssueBadge' => \IssueBadge\Laravel\Facades\IssueBadge::class,
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('issuebadge.api_key', 'test-api-key');
        $app['config']->set('issuebadge.base_url', 'https://api.example.com');
        $app['config']->set('issuebadge.timeout', 30);
    }
}