<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('creates, updates, and deletes an empty category', function () {
    $this->get(route('categories.create'))
        ->assertOk()
        ->assertSee('إضافة تصنيف جديد');

    $this->post(route('categories.store'), ['name' => 'Laravel'])
        ->assertRedirect(route('categories.index'));

    $category = Category::query()->where('name', 'Laravel')->firstOrFail();

    $this->get(route('categories.edit', $category))
        ->assertOk()
        ->assertSee('Laravel');

    $this->put(route('categories.update', $category), ['name' => 'Laravel Tips'])
        ->assertRedirect(route('categories.index'));
    $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Laravel Tips']);

    $this->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'));
    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

it('prevents deleting a category that still has posts', function () {
    $category = Category::factory()->create();
    $post = Post::factory()->for($category)->create();

    $this->delete(route('categories.destroy', $category))
        ->assertRedirect(route('categories.index'))
        ->assertSessionHasErrors('category');

    $this->assertModelExists($category);
    $this->assertModelExists($post);
});

it('rejects a category name that already exists', function () {
    Category::factory()->create(['name' => 'Laravel']);

    $this->from(route('categories.index'))
        ->post(route('categories.store'), ['name' => 'Laravel'])
        ->assertRedirect(route('categories.index'))
        ->assertSessionHasErrors('name');

    $this->assertDatabaseCount('categories', 1);
});

it('shows only posts that belong to the requested category', function () {
    $category = Category::factory()->create(['name' => 'Laravel']);
    $otherCategory = Category::factory()->create(['name' => 'PHP']);
    $author = User::factory()->create();
    $matchingPost = Post::factory()->for($author)->for($category)->create(['title' => 'Laravel post']);
    Post::factory()->for($author)->for($otherCategory)->create(['title' => 'PHP post']);

    $this->get(route('categories.show', $category))
        ->assertOk()
        ->assertSee($matchingPost->title)
        ->assertDontSee('PHP post');
});
