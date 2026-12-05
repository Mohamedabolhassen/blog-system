@extends('layouts.layouts')

@section('title', $post->title)

@section('content')
<main class="container py-4">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <article class="card shadow-sm">
        <div class="card-body">
            @if ($post->category)
                <a href="{{ route('categories.show', $post->category) }}" class="badge bg-primary text-decoration-none">
                    {{ $post->category->name }}
                </a>
            @endif
            <h1 class="h2 mt-3">{{ $post->title }}</h1>
            <p class="text-muted small">
                {{ $post->user->name }} · نُشر في {{ $post->created_at->format('Y-m-d') }}
            </p>
            <div class="mb-3">
                @foreach ($post->tags as $tag)
                    <span class="badge bg-light text-dark">{{ $tag->name }}</span>
                @endforeach
            </div>
            <div class="mt-4">{{ $post->content }}</div>
            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-warning">تعديل المقال</a>
                <a href="{{ route('posts.index') }}" class="btn btn-secondary">العودة للمقالات</a>
            </div>
        </div>
    </article>
</main>
@endsection
