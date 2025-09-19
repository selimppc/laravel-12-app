<?php

namespace Modules\Blog\Http\Controllers;

use Illuminate\Routing\Controller;

final class PostController extends Controller
{
    public function index()
    {
        // For now, return a view
        return view('blog::index', [
            'posts' => [
                ['id' => 1, 'title' => 'First Post'],
                ['id' => 2, 'title' => 'Another Post'],
            ],
        ]);
    }
}
