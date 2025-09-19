<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

final class ModulesBootstrapServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Use config cache in prod; no IO here.
        $modules = config('modules.enabled', []);
        foreach ($modules as $meta) {
            if (!empty($meta['provider'])) {
                $this->app->register($meta['provider']);
            }
        }
    }
}
