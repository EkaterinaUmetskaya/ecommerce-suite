<?php

namespace EkaterinaUmetskaya\FlowerSuite;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;
use Illuminate\Http\Client\Factory as HttpFactory;
use EkaterinaUmetskaya\FlowerSuite\Http\Middleware\CheckApiVersion;
use EkaterinaUmetskaya\FlowerSuite\Services\Currency\CurrencyRateManager;
use EkaterinaUmetskaya\FlowerSuite\Services\Delivery\DeliveryCostManager;

class FlowerSuiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/flower-suite.php', 'flower-suite');

        $this->app->singleton(CurrencyRateManager::class, function ($app) {
            return new CurrencyRateManager($app['cache.store'], $app['config'], $app->make(HttpFactory::class));
        });

        $this->app->singleton(DeliveryCostManager::class, function ($app) {
            return new DeliveryCostManager($app['config'], $app->make(HttpFactory::class));
        });

        $this->app->alias(CurrencyRateManager::class, 'flower.currency');
        $this->app->alias(DeliveryCostManager::class, 'flower.delivery');
    }

    public function boot(Router $router): void
    {
        $router->aliasMiddleware('flower.api.version', CheckApiVersion::class);

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'flower-suite');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');
        $this->loadRoutesFrom(__DIR__ . '/../routes/api.php');

        $this->publishes([
            __DIR__ . '/../config/flower-suite.php' => config_path('flower-suite.php'),
        ], 'flower-suite-config');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/flower-suite'),
        ], 'flower-suite-views');

        $this->publishes([
            __DIR__ . '/../database/migrations' => database_path('migrations'),
        ], 'flower-suite-migrations');

        $this->publishes([
            __DIR__ . '/../database/factories' => database_path('factories/FlowerSuite'),
            __DIR__ . '/../database/seeders' => database_path('seeders/FlowerSuite'),
        ], 'flower-suite-database');

        $this->publishes([
            __DIR__ . '/../tests' => base_path('tests/FlowerSuite'),
        ], 'flower-suite-tests');
    }
}
