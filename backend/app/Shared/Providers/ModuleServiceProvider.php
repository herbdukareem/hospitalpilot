<?php

namespace App\Shared\Providers;

use Illuminate\Support\ServiceProvider;

abstract class ModuleServiceProvider extends ServiceProvider
{
    /**
     * The module name.
     */
    protected string $moduleName;

    /**
     * The module path.
     */
    protected string $modulePath;

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->registerConfig();
        $this->registerBindings();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadMigrations();
        $this->loadRoutes();
        $this->publishAssets();
    }

    /**
     * Register module configuration.
     */
    protected function registerConfig(): void
    {
        if (file_exists($this->modulePath . '/config.php')) {
            $this->mergeConfigFrom(
                $this->modulePath . '/config.php',
                strtolower($this->moduleName)
            );
        }
    }

    /**
     * Register module bindings.
     */
    abstract protected function registerBindings(): void;

    /**
     * Load module migrations.
     */
    protected function loadMigrations(): void
    {
        $migrationsPath = $this->modulePath . '/Infrastructure/Database/Migrations';

        if (is_dir($migrationsPath)) {
            $this->loadMigrationsFrom($migrationsPath);
        }
    }

    /**
     * Load module routes.
     */
    protected function loadRoutes(): void
    {
        $routesPath = $this->modulePath . '/Presentation/Routes';

        if (file_exists($routesPath . '/api.php')) {
            $this->loadRoutesFrom($routesPath . '/api.php');
        }

        if (file_exists($routesPath . '/web.php')) {
            $this->loadRoutesFrom($routesPath . '/web.php');
        }
    }

    /**
     * Publish module assets.
     */
    protected function publishAssets(): void
    {
        // Can be overridden in child classes
    }

    /**
     * Get the module name.
     */
    public function getModuleName(): string
    {
        return $this->moduleName;
    }
}

