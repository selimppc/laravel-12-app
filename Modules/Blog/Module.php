<?php

namespace Modules\Blog;

use Modules\Blog\Providers\BlogServiceProvider;

final class Module
{
    public static function definition(): array
    {
        return [
            'name'     => 'Blog',
            'provider' => BlogServiceProvider::class,
        ];
    }
}
