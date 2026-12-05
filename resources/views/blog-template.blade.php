@extends('layouts.layouts')

@section('title', 'مدونتي')

@section('content')
@if (session('status'))
    <div class="container mt-3">
        <div class="alert alert-success">{{ session('status') }}</div>
    </div>
@endif
<header class="blog-header text-center">
    <div class="container">
        <h1 class="display-5 fw-bold">مرحباً في مدونتي</h1>
        <p class="lead mb-0">مقالات عن البرمجة والتقنية والتصميم</p>
    </div>
</header>

<main class="container">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 mb-0">أحدث المقالات</h2>
                <a href="{{ route('posts.create') }}" class="btn btn-success btn-sm">+ مقال جديد</a>
            </div>

            <form action="{{ route('posts.index') }}" method="GET" class="input-group mb-4">
                <input type="search" name="search" class="form-control" value="{{ $search }}"
                       placeholder="ابحث في المقالات والتصنيفات" aria-label="بحث المقالات">
                <button class="btn btn-outline-primary" type="submit">بحث</button>
                @if ($search !== '')
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">مسح</a>
                @endif
            </form>

            @forelse ($posts as $post)
                <article class="card mb-4 shadow-sm">
                    <div class="card-body">
                        @if ($post->category)
                            <a href="{{ route('categories.show', $post->category) }}" class="badge bg-primary text-decoration-none">
                                {{ $post->category->name }}
                            </a>
                        @endif
                        <h3 class="h5 card-title">
                            <a href="{{ route('posts.show', $post) }}" class="text-dark text-decoration-none">
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="text-muted small">
                            {{ $post->user->name }} · نُشر في {{ $post->created_at->format('Y-m-d') }}
                        </p>
                        <p class="card-text">{{ \Illuminate\Support\Str::limit($post->content, 220) }}</p>
                        @foreach ($post->tags as $tag)
                            <span class="badge bg-light text-dark">{{ $tag->name }}</span>
                        @endforeach
                        <div class="d-flex gap-2">
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-sm btn-outline-primary">اقرأ المزيد</a>
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-warning">تعديل</a>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal-{{ $post->id }}">حذف</button>
                        </div>
                    </div>
                </article>

                <div class="modal fade" id="deleteModal-{{ $post->id }}" tabindex="-1"
                     aria-labelledby="deleteModalLabel-{{ $post->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteModalLabel-{{ $post->id }}">تأكيد الحذف</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="إغلاق"></button>
                                </div>
                                <div class="modal-body">
                                    هل أنت متأكد إنك عايز تحذف المقال ده؟ مش هينفع ترجعه تاني.
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                    <button type="submit" class="btn btn-danger">حذف</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">
                    {{ $search !== '' ? 'لا توجد نتائج تطابق بحثك.' : 'لا توجد مقالات حتى الآن.' }}
                </p>
            @endforelse

            <div class="d-flex justify-content-center">
                {{ $posts->links() }}
            </div>
        </div>

        <aside class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header fw-bold">عن المدونة</div>
                <div class="card-body small">
                    مدونة بسيطة بنشارك فيها مقالات ومعلومات مفيدة في مجال البرمجة.
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header fw-bold">التصنيفات</div>
                <ul class="list-group list-group-flush">
                    @forelse ($categories as $category)
                        <li class="list-group-item d-flex justify-content-between">
                            <a href="{{ route('categories.show', $category) }}" class="text-decoration-none">
                                {{ $category->name }}
                            </a>
                            <span class="badge bg-secondary">{{ $category->posts_count }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">لا توجد تصنيفات بعد.</li>
                    @endforelse
                </ul>
            </div>
        </aside>

    </div>
</main>

@endsection
