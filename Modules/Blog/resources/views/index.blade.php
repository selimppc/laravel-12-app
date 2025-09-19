@extends('layouts.app')

@section('title', 'Blog Posts')
@section('page-title', 'Blog')

@section('content')
    <h2>Latest Blog Posts</h2>

    <div class="posts-list">
        @foreach($posts as $post)
            <div class="post-item">
                <h3>{{ $post['title'] }}</h3>
                <p>Post ID: {{ $post['id'] }}</p>
            </div>
        @endforeach
    </div>
@endsection

@section('styles')
<style>
    .posts-list {
        margin-top: 2rem;
    }
    .post-item {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1rem;
        transition: box-shadow 0.3s;
    }
    .post-item:hover {
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .post-item h3 {
        margin: 0 0 0.5rem 0;
        color: #495057;
    }
    .post-item p {
        margin: 0;
        color: #6c757d;
        font-size: 0.9rem;
    }
</style>
@endsection
