<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('creates a post without an image and displays it', function () {
    $category = new Category;
    $category->name = 'Laravel';
    $category->save();

    $user = User::factory()->create();

    $this->post(route('posts.store'), [
        'title' => 'A sample post',
        'body' => 'A sample post body.',
        'category_id' => $category->id,
        'user_id' => $user->id,
    ])->assertRedirect(route('posts.index'));

    $this->assertDatabaseHas('posts', [
        'title' => 'A sample post',
        'content' => 'A sample post body.',
        'category_id' => $category->id,
        'image' => null,
    ]);

    $post = Post::query()->where('title', 'A sample post')->firstOrFail();

    $this->get(route('posts.show', $post))
        ->assertOk()
        ->assertSee('A sample post')
        ->assertSee('A sample post body.');
});

it('updates an existing post and keeps its image null', function () {
    $category = new Category;
    $category->name = 'Laravel';
    $category->save();

    $user = User::factory()->create();

    $post = new Post;
    $post->title = 'Original title';
    $post->content = 'Original body';
    $post->category_id = $category->id;
    $post->user_id = $user->id;
    $post->image = null;
    $post->save();

    $this->get(route('posts.edit', $post))
        ->assertOk()
        ->assertSee('Original title');

    $this->put(route('posts.update', $post), [
        'title' => 'Updated title',
        'body' => 'Updated body',
        'category_id' => $category->id,
    ])->assertRedirect(route('posts.show', $post));

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Updated title',
        'content' => 'Updated body',
        'category_id' => $category->id,
        'image' => null,
    ]);
});
