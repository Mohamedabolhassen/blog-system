@extends('layouts.layouts')

@section('title', 'إدارة التصنيفات')

@section('content')
<main class="container">
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">كل التصنيفات</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>الاسم</th>
                                <th>عدد المقالات</th>
                                <th class="text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td><span class="badge bg-secondary">{{ $category->posts_count }}</span></td>
                                    <td class="text-center">
                                        <a href="{{ route('categories.show', $category) }}"
                                           class="btn btn-sm btn-outline-primary">عرض المقالات</a>
                                        <a href="{{ route('categories.edit', $category) }}"
                                           class="btn btn-sm btn-outline-warning">تعديل</a>
                                        <form action="{{ route('categories.destroy', $category) }}" method="POST"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('هل تريد حذف هذا التصنيف؟')">حذف</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">لا توجد تصنيفات حتى الآن.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header fw-bold">إضافة تصنيف جديد</div>
                <div class="card-body">
                    @include('categories._form', [
                        'action' => route('categories.store'),
                        'method' => 'POST',
                        'buttonText' => 'إضافة',
                        'category' => null,
                    ])
                </div>
            </div>
        </div>

    </div>
</main>
@endsection
