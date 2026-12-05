<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('deletes a post submitted from its confirmation form', function () {
    $category = new Category;
    $category->name = 'Laravel';
    $category->save();

    $user = User::factory()->create();

    $post = new Post;
    $post->title = 'Post to delete';
    $post->Categories = 'Laravel';
    $post->content = 'Post content';
    $post->user_id = $user->id;
    $post->category_id = $category->id;
    $post->save();

    $this->get(route('posts.index'))
        ->assertOk()
        ->assertSee(route('posts.destroy', $post), false)
        ->assertSee('name="_method" value="DELETE"', false);

    $this->delete(route('posts.destroy', $post))
        ->assertRedirect(route('posts.index'));

    $this->assertDatabaseMissing('posts', ['id' => $post->id]);
});
