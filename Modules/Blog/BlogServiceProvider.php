<?php

// Modules/Blog/BlogServiceProvider.php
namespace Modules\Blog;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

final class BlogServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (! app()->routesAreCached()) {
            Route::middleware('web')
                ->prefix('blog')
                ->group(__DIR__.'/routes.php');
        }

        $this->loadViewsFrom(__DIR__.'/resources/views', 'blog');

        if ($this->app->runningInConsole()) {
            $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        }
    }
}
