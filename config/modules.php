<?php

return [
    // written/updated by our artisan command in non-prod too
    'enabled' => [
        'Blog'    => ['provider' => Modules\Blog\BlogServiceProvider::class],
        // 'Catalog' => ['provider' => Modules\Catalog\Providers\CatalogServiceProvider::class],
    ],
];
