<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('rejects missing and nonexistent category IDs when creating a post', function (?int $categoryId) {
    $user = User::factory()->create();

    $postData = [
        'title' => 'A sample post',
        'body' => 'A sample post body.',
        'user_id' => $user->id,
        'user_id' => $user->id,
    ];

    if ($categoryId !== null) {
        $postData['category_id'] = $categoryId;
    }

    $this->from(route('posts.create'))
        ->post(route('posts.store'), $postData)
        ->assertRedirect(route('posts.create'))
        ->assertSessionHasErrors('category_id');

    $this->assertDatabaseMissing('posts', ['title' => 'A sample post']);
})->with([
    'missing category' => [null],
    'unknown category' => [999999],
]);
