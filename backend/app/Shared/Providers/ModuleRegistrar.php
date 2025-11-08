<?php

namespace App\Shared\Providers;

use Illuminate\Support\Facades\File;

class ModuleRegistrar
{
    /**
     * Get all module service providers.
     */
    public static function getModuleProviders(): array
    {
        $providers = [];
        $modulesPath = app_path('Modules');

        if (!File::exists($modulesPath)) {
            return $providers;
        }

        $modules = File::directories($modulesPath);

        foreach ($modules as $modulePath) {
            $moduleName = basename($modulePath);
            $providerClass = "App\\Modules\\{$moduleName}\\Infrastructure\\Providers\\{$moduleName}ServiceProvider";

            if (class_exists($providerClass)) {
                $providers[] = $providerClass;
            }
        }

        return $providers;
    }

    /**
     * Get all registered modules.
     */
    public static function getModules(): array
    {
        $modules = [];
        $modulesPath = app_path('Modules');

        if (!File::exists($modulesPath)) {
            return $modules;
        }

        $moduleDirs = File::directories($modulesPath);

        foreach ($moduleDirs as $modulePath) {
            $moduleName = basename($modulePath);
            $modules[] = [
                'name' => $moduleName,
                'path' => $modulePath,
                'namespace' => "App\\Modules\\{$moduleName}",
            ];
        }

        return $modules;
    }
}

