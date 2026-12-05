<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('posts.index') }}">مدونتي</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#site-navigation"
                aria-controls="site-navigation" aria-expanded="false" aria-label="فتح القائمة">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="site-navigation">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('posts.index') }}">الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('categories.index') }}">التصنيفات</a>
                </li>
            </ul>
            <a href="{{ route('posts.create') }}" class="btn btn-success">+ إضافة مقال</a>
        </div>
    </div>
</nav>