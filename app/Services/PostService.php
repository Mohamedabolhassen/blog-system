<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class PostService
{
    public function paginate(?string $search = null): LengthAwarePaginator
    {
        $posts = Post::query()
            ->join('categories', 'categories.id', '=', 'posts.category_id')
            ->select('posts.*')
            ->with(['category', 'user', 'tags']);

        if ($search !== null && $search !== '') {
            $posts->where(function (Builder $query) use ($search): void {
                $query->where('posts.title', 'like', "%{$search}%")
                    ->orWhere('posts.content', 'like', "%{$search}%")
                    ->orWhere('categories.name', 'like', "%{$search}%");
            });
        }

        return $posts
            ->orderByDesc('posts.created_at')
            ->orderByDesc('posts.id')
            ->paginate(10)
            ->withQueryString();
    }

    public function paginateForCategory(Category $category): LengthAwarePaginator
    {
        return $category->posts()
            ->with(['category', 'user', 'tags'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10);
    }

    /**
     * @param array{
     *     title: string,
     *     body: string,
     *     category_id: int,
     *     user_id: int,
     *     tags?: array<int, int>
     * } $data
     */
    public function create(array $data): Post
    {
        return DB::transaction(function () use ($data): Post {
            $tagIds = array_map('intval', $data['tags'] ?? []);
            unset($data['tags']);
            $data['content'] = $data['body'];
            unset($data['body']);
            $data['category_id'] = (int) $data['category_id'];
            $data['user_id'] = (int) $data['user_id'];

            $post = Post::create($data);
            $post->tags()->sync($tagIds);

            return $post;
        });
    }

    /**
     * @param array{
     *     title: string,
     *     body: string,
     *     category_id: int,
     *     user_id?: int,
     *     tags?: array<int, int>
     * } $data
     */
    public function update(Post $post, array $data): void
    {
        DB::transaction(function () use ($post, $data): void {
            $tagIds = array_map('intval', $data['tags'] ?? []);
            unset($data['tags']);
            $data['content'] = $data['body'];
            unset($data['body']);
            $data['category_id'] = (int) $data['category_id'];
            if (isset($data['user_id'])) {
                $data['user_id'] = (int) $data['user_id'];
            }

            $post->update($data);
            $post->tags()->sync($tagIds);
        });
    }
}
