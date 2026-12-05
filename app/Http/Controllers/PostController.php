<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Services\PostService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function __construct(private PostService $postService) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['search'] ?? '');

        return view('blog-template', [
            'posts' => $this->postService->paginate($search),
            'categories' => Category::query()->withCount('posts')->orderBy('name')->get(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('add-post', [
            'categories' => Category::query()->orderBy('name')->get(),
            'users' => User::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $this->postService->create($request->validated());

        return to_route('posts.index')->with('status', 'Post created.');
    }

    public function show(Post $post): View
    {
        return view('show-post', [
            'post' => $post->load(['category', 'user', 'tags']),
        ]);
    }

    public function edit(Post $post): View
    {
        return view('edit-post', [
            'post' => $post->load('tags'),
            'categories' => Category::query()->orderBy('name')->get(),
            'users' => User::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->postService->update($post, $request->validated());

        return to_route('posts.show', $post)->with('status', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return to_route('posts.index')->with('status', 'Post deleted.');
    }
}
