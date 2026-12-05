<?php

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('renders each page with the shared header and footer', function (string $url, string $pageContent) {
    $this->get($url)
        ->assertOk()
        ->assertSee('مدونتي')
        ->assertSee($pageContent)
        ->assertSee('جميع الحقوق محفوظة');
})->with([
    ['/', 'أحدث المقالات'],
    ['/categories', 'كل التصنيفات'],
    ['/posts/create', 'إضافة مقال جديد'],
]);
