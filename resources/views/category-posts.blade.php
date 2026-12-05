@extends('layouts.layouts')

@section('title', $category->name)

@section('content')
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2">{{ $category->name }}</h1>
            <p class="text-muted mb-0">المقالات في هذا التصنيف</p>
        </div>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">كل التصنيفات</a>
    </div>

    @forelse ($posts as $post)
        <article class="card mb-3 shadow-sm">
            <div class="card-body">
                <h2 class="h5">
                    <a href="{{ route('posts.show', $post) }}" class="text-dark text-decoration-none">
                        {{ $post->title }}
                    </a>
                </h2>
                <p class="text-muted small">{{ $post->user->name }} · {{ $post->created_at->format('Y-m-d') }}</p>
                <p>{{ \Illuminate\Support\Str::limit($post->content, 220) }}</p>
                @foreach ($post->tags as $tag)
                    <span class="badge bg-light text-dark">{{ $tag->name }}</span>
                @endforeach
            </div>
        </article>
    @empty
        <p class="text-muted">لا توجد مقالات في هذا التصنيف حتى الآن.</p>
    @endforelse

    {{ $posts->links() }}
</main>
@endsection
