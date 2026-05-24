<?php

namespace EkaterinaUmetskaya\FlowerSuite\Tests;

use EkaterinaUmetskaya\FlowerSuite\FlowerSuiteServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app): array
    {
        return [FlowerSuiteServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $app['config']->set('flower-suite.default_api_version', 1);
    }
}
