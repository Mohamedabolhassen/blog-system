<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('searches post titles, content, and category names', function () {
    $category = Category::factory()->create(['name' => 'Laravel Search']);
    $author = User::factory()->create();
    $post = Post::factory()->for($author)->for($category)->create([
        'title' => 'A useful article',
        'content' => 'Searchable words in the article body.',
    ]);

    $this->get(route('posts.index', ['search' => 'Searchable']))
        ->assertOk()
        ->assertSee($post->title);

    $this->get(route('posts.index', ['search' => 'Laravel Search']))
        ->assertOk()
        ->assertSee($post->title);
});

it('paginates posts ten at a time and keeps the search query in pagination links', function () {
    $category = Category::factory()->create();
    $author = User::factory()->create();

    Post::factory()
        ->count(11)
        ->for($author)
        ->for($category)
        ->create(['title' => 'Pagination example']);

    $this->get(route('posts.index', ['search' => 'Pagination']))
        ->assertOk()
        ->assertViewHas('posts', function ($posts): bool {
            return $posts->count() === 10
                && $posts->total() === 11
                && str_contains($posts->nextPageUrl(), 'search=Pagination');
        });
});

it('treats search text as a value instead of executable SQL', function () {
    $category = Category::factory()->create();
    $author = User::factory()->create();
    Post::factory()->for($author)->for($category)->create(['title' => 'A public article']);

    $this->get(route('posts.index', ['search' => "' OR 1=1 --"]))
        ->assertOk()
        ->assertViewHas('posts', fn ($posts): bool => $posts->isEmpty());
});

it('saves and displays the tags selected for a post', function () {
    $category = Category::factory()->create();
    $author = User::factory()->create();
    $tag = Tag::factory()->create(['name' => 'Beginner']);

    $this->post(route('posts.store'), [
        'title' => 'Tagged article',
        'body' => 'An article with a selected tag.',
        'category_id' => $category->id,
        'user_id' => $author->id,
        'tags' => [$tag->id],
    ])->assertRedirect(route('posts.index'));

    $post = Post::query()->where('title', 'Tagged article')->firstOrFail();
    $this->assertDatabaseHas('post_tag', ['post_id' => $post->id, 'tag_id' => $tag->id]);

    $this->get(route('posts.show', $post))
        ->assertOk()
        ->assertSee($tag->name);
});

it('rejects a tag that does not exist when creating a post', function () {
    $category = Category::factory()->create();
    $author = User::factory()->create();

    $this->from(route('posts.create'))
        ->post(route('posts.store'), [
            'title' => 'Invalid tag article',
            'body' => 'The tag id is invalid.',
            'category_id' => $category->id,
            'user_id' => $author->id,
            'tags' => [999999],
        ])
        ->assertRedirect(route('posts.create'))
        ->assertSessionHasErrors('tags.0');

    $this->assertDatabaseMissing('posts', ['title' => 'Invalid tag article']);
});
