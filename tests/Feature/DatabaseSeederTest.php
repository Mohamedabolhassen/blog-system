<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('creates sample posts with categories and tags', function () {
    $this->seed(DatabaseSeeder::class);

    $this->assertDatabaseCount('categories', 4);
    $this->assertDatabaseCount('tags', 6);
    $this->assertDatabaseCount('posts', 30);
    $this->assertDatabaseCount('post_tag', 90);
});
