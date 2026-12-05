@extends('layouts.layouts')

@section('title', 'تعديل مقال')

@section('content')
<main class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-header fw-bold">
                    تعديل المقال
                </div>
                <div class="card-body">

                  
                    <form action="{{ route('posts.update', $post) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label for="title" class="form-label">عنوان المقال</label>
                            <input type="text" class="form-control" id="title" name="title"
                                   placeholder="اكتب عنوان المقال" value="{{ old('title', $post->title) }}">
                            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">التصنيف</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">اختر تصنيفاً</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected(old('category_id', $post->category_id) == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="user_id" class="form-label">الكاتب</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        @selected(old('user_id', $post->user_id) == $user->id)>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <fieldset class="mb-3">
                            <legend class="form-label">الوسوم</legend>
                            @php($selectedTags = old('tags', $post->tags->modelKeys()))
                            @foreach ($tags as $tag)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="tags[]"
                                           id="tag-{{ $tag->id }}" value="{{ $tag->id }}"
                                           @checked(in_array($tag->id, $selectedTags))>
                                    <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
                                </div>
                            @endforeach
                            @error('tags') <div class="text-danger">{{ $message }}</div> @enderror
                            @error('tags.*') <div class="text-danger">{{ $message }}</div> @enderror
                        </fieldset>

                        <div class="mb-3">
                            <label for="body" class="form-label">محتوى المقال</label>
                            <textarea class="form-control" id="body" name="body" rows="8"
                                      placeholder="اكتب محتوى المقال هنا...">{{ old('body', $post->content) }}</textarea>
                            @error('body') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">حفظ المقال</button>
                            <a href="{{ route('posts.show', $post) }}" class="btn btn-secondary">إلغاء</a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</main>

@endsection
