@extends('layouts.layouts')

@section('title', 'تعديل التصنيف')

@section('content')
<main class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header fw-bold">تعديل التصنيف</div>
        <div class="card-body">
            @include('categories._form', [
                'action' => route('categories.update', $category),
                'method' => 'PUT',
                'buttonText' => 'حفظ التعديلات',
                'category' => $category,
            ])
        </div>
    </div>
</main>
@endsection
