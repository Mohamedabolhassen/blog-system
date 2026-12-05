@extends('layouts.layouts')

@section('title', 'إضافة تصنيف')

@section('content')
<main class="container py-4">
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
</main>
@endsection
