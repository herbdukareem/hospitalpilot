<?php

namespace App\Providers;

use App\Shared\Providers\ModuleRegistrar;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Auto-register module service providers
        $this->registerModules();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Register all module service providers.
     */
    protected function registerModules(): void
    {
        $moduleProviders = ModuleRegistrar::getModuleProviders();

        foreach ($moduleProviders as $provider) {
            $this->app->register($provider);
        }
    }
}
