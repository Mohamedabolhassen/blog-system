<form action="{{ $action }}" method="POST">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="mb-3">
        <label for="name" class="form-label">اسم التصنيف</label>
        <input type="text" class="form-control" id="name" name="name"
               value="{{ old('name', $category?->name) }}" required maxlength="255">
        @error('name') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <button type="submit" class="btn btn-success">{{ $buttonText }}</button>
    <a href="{{ route('categories.index') }}" class="btn btn-secondary">إلغاء</a>
</form>
