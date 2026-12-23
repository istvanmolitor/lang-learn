<?php

use App\Models\Language;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('languages.index'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can view the languages list', function () {
    $user = User::factory()->create();
    Language::factory()->create(['code' => 'en', 'name' => 'English', 'native_name' => 'English']);

    $response = $this->actingAs($user)->get(route('languages.index'));

    $response->assertOk();
});

test('a language can be created', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('languages.store'), [
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('languages.index'));

    $this->assertDatabaseHas('languages', [
        'code' => 'en',
        'name' => 'English',
        'native_name' => 'English',
    ]);
});

test('a language code must be unique', function () {
    $user = User::factory()->create();
    Language::factory()->create(['code' => 'en']);

    $response = $this
        ->actingAs($user)
        ->from(route('languages.create'))
        ->post(route('languages.store'), [
            'code' => 'en',
            'name' => 'English',
            'native_name' => 'English',
        ]);

    $response
        ->assertSessionHasErrors('code')
        ->assertRedirect(route('languages.create'));
});

test('a language can be updated', function () {
    $user = User::factory()->create();
    $language = Language::factory()->create(['code' => 'en', 'name' => 'English']);

    $response = $this
        ->actingAs($user)
        ->put(route('languages.update', $language), [
            'code' => 'en',
            'name' => 'English (US)',
            'native_name' => 'English (US)',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('languages.index'));

    expect($language->refresh()->name)->toBe('English (US)');
});

test('a language can be deleted', function () {
    $user = User::factory()->create();
    $language = Language::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('languages.destroy', $language));

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('languages.index'));

    expect($language->fresh())->toBeNull();
});

test('deleting a language unsets it from users', function () {
    $user = User::factory()->create();
    $language = Language::factory()->create();
    $learner = User::factory()->create(['language_id' => $language->id, 'learning_language_id' => $language->id]);

    $this
        ->actingAs($user)
        ->delete(route('languages.destroy', $language));

    expect($learner->refresh()->language_id)->toBeNull();
    expect($learner->refresh()->learning_language_id)->toBeNull();
});
