<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Laravel', 'PHP', 'Database', 'Frontend'])
            ->map(fn (string $name): Category => Category::query()->firstOrCreate(['name' => $name]));
        $tags = collect(['Beginner', 'Tutorial', 'Web Development', 'Tips', 'News', 'Guide'])
            ->map(fn (string $name): Tag => Tag::query()->firstOrCreate(['name' => $name]));
        $author = User::query()->firstOrCreate(
            ['email' => 'writer@example.com'],
            ['name' => 'Blog Author', 'password' => 'password'],
        );

        for ($postNumber = 1; $postNumber <= 30; $postNumber++) {
            $post = Post::factory()
                ->for($author)
                ->for($categories->random())
                ->create();
            $post->tags()->sync($tags->random(3)->pluck('id')->all());
        }
    }
}
