<?php

use App\Models\Language;
use App\Models\User;
use Illuminate\Support\Facades\App;

test('the app locale follows the authenticated user\'s native language', function () {
    $hungarian = Language::factory()->create(['code' => 'hu']);
    $user = User::factory()->create(['language_id' => $hungarian->id]);

    $this->actingAs($user)->get(route('dashboard'));

    expect(App::getLocale())->toBe('hu');
});

test('an unsupported native language code falls back to the default locale', function () {
    $klingon = Language::factory()->create(['code' => 'tlh']);
    $user = User::factory()->create(['language_id' => $klingon->id]);

    $this->actingAs($user)->get(route('dashboard'));

    expect(App::getLocale())->toBe(config('app.locale'));
});

test('guests use the default locale', function () {
    $this->get(route('home'));

    expect(App::getLocale())->toBe(config('app.locale'));
});
