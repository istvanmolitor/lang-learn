<?php

use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;
use App\Models\Question;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('lessons.index'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can view the lessons list', function () {
    $user = User::factory()->create();
    Lesson::factory()->create();

    $response = $this->actingAs($user)->get(route('lessons.index'));

    $response->assertOk();
});

test('authenticated users can view a lesson', function () {
    $user = User::factory()->create();
    $lesson = Lesson::factory()->create();

    $response = $this->actingAs($user)->get(route('lessons.show', $lesson));

    $response->assertOk();
});

test('a lesson show page includes its prerequisites and dependents', function () {
    $user = User::factory()->create();
    $language = Language::factory()->create();
    $prerequisite = Lesson::factory()->for($language)->create(['title' => 'To be']);
    $lesson = Lesson::factory()->for($language)->create(['title' => 'Present simple']);
    $dependent = Lesson::factory()->for($language)->create(['title' => 'Present perfect']);
    $lesson->prerequisites()->attach($prerequisite);
    $dependent->prerequisites()->attach($lesson);

    $response = $this
        ->actingAs($user)
        ->get(route('lessons.show', $lesson))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('lesson.prerequisites.0.title', 'To be')
            ->where('lesson.dependents.0.title', 'Present perfect')
        );
});

test('a non-admin viewing a lesson does not receive question answers', function () {
    $user = User::factory()->create();
    $lesson = Lesson::factory()->create();
    $question = Question::factory()->multipleChoice()->create(['knowledge_item_id' => $lesson->knowledge_item_id]);
    $question->options()->create(['text' => 'Correct', 'is_correct' => true]);

    $response = $this->actingAs($user)->get(route('lessons.show', $lesson));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('lesson.knowledge_item.questions.0.question', $question->question)
            ->missing('lesson.knowledge_item.questions.0.correct_answer')
            ->missing('lesson.knowledge_item.questions.0.options')
        );
});

test('an admin viewing a lesson receives question answers', function () {
    $user = User::factory()->admin()->create();
    $lesson = Lesson::factory()->create();
    $question = Question::factory()->multipleChoice()->create(['knowledge_item_id' => $lesson->knowledge_item_id]);
    $question->options()->create(['text' => 'Correct', 'is_correct' => true]);

    $response = $this->actingAs($user)->get(route('lessons.show', $lesson));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('lesson.knowledge_item.questions.0.options.0.is_correct', true)
        );
});

test('a lesson test page does not leak question answers', function () {
    $user = User::factory()->create();
    $lesson = Lesson::factory()->create();
    $question = Question::factory()->multipleChoice()->create(['knowledge_item_id' => $lesson->knowledge_item_id]);
    $question->options()->create(['text' => 'Correct', 'is_correct' => true]);

    $response = $this->actingAs($user)->get(route('lessons.test', $lesson));

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('questions.0.question', $question->question)
            ->missing('questions.0.correct_answer')
            ->missing('questions.0.options.0.is_correct')
        );
});

test('a non-admin user cannot create a lesson', function () {
    $user = User::factory()->create();
    $language = Language::factory()->create();
    $level = Level::factory()->create(['code' => 'A1']);

    $response = $this
        ->actingAs($user)
        ->post(route('lessons.store'), [
            'language_id' => $language->id,
            'slug' => 'to-be',
            'title' => 'The verb to be',
            'level_id' => $level->id,
            'position' => 10,
            'content' => 'Lesson content about the verb to be.',
        ]);

    $response->assertForbidden();
    $this->assertDatabaseMissing('lessons', ['slug' => 'to-be']);
});

test('an admin can create a lesson', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();
    $level = Level::factory()->create(['code' => 'A1']);

    $response = $this
        ->actingAs($user)
        ->post(route('lessons.store'), [
            'language_id' => $language->id,
            'slug' => 'to-be',
            'title' => 'The verb to be',
            'level_id' => $level->id,
            'position' => 10,
            'content' => 'Lesson content about the verb to be.',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('lessons.index'));

    $this->assertDatabaseHas('lessons', [
        'language_id' => $language->id,
        'slug' => 'to-be',
        'title' => 'The verb to be',
        'level_id' => $level->id,
    ]);
});

test('a lesson can be created with prerequisites', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();
    $toBe = Lesson::factory()->for($language)->create(['slug' => 'to-be']);
    $articles = Lesson::factory()->for($language)->create(['slug' => 'articles']);

    $response = $this
        ->actingAs($user)
        ->post(route('lessons.store'), [
            'language_id' => $language->id,
            'slug' => 'present-simple',
            'title' => 'Present Simple',
            'level_id' => Level::factory()->create()->id,
            'content' => 'Lesson content.',
            'prerequisite_ids' => [$toBe->id, $articles->id],
        ]);

    $response->assertSessionHasNoErrors();

    $lesson = Lesson::query()->where('slug', 'present-simple')->firstOrFail();
    expect($lesson->prerequisites()->pluck('lessons.id')->sort()->values()->all())
        ->toBe([$toBe->id, $articles->id]);
});

test('a lesson slug must be unique', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();
    Lesson::factory()->for($language)->create(['slug' => 'to-be']);

    $response = $this
        ->actingAs($user)
        ->from(route('lessons.create'))
        ->post(route('lessons.store'), [
            'language_id' => $language->id,
            'slug' => 'to-be',
            'title' => 'Duplicate',
            'level_id' => Level::factory()->create()->id,
            'content' => 'Content.',
        ]);

    $response
        ->assertSessionHasErrors('slug')
        ->assertRedirect(route('lessons.create'));
});

test('a lesson level_id must reference an existing level', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from(route('lessons.create'))
        ->post(route('lessons.store'), [
            'language_id' => $language->id,
            'slug' => 'to-be',
            'title' => 'The verb to be',
            'level_id' => 999999,
            'content' => 'Content.',
        ]);

    $response->assertSessionHasErrors('level_id');
});

test('a lesson cannot be its own prerequisite', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();
    $lesson = Lesson::factory()->for($language)->create();

    $response = $this
        ->actingAs($user)
        ->from(route('lessons.edit', $lesson))
        ->put(route('lessons.update', $lesson), [
            'language_id' => $language->id,
            'slug' => $lesson->slug,
            'title' => $lesson->title,
            'level_id' => $lesson->level_id,
            'content' => $lesson->content,
            'prerequisite_ids' => [$lesson->id],
        ]);

    $response->assertSessionHasErrors('prerequisite_ids.0');
});

test('a non-admin user cannot update a lesson', function () {
    $user = User::factory()->create();
    $language = Language::factory()->create();
    $lesson = Lesson::factory()->for($language)->create(['title' => 'Old title']);

    $response = $this
        ->actingAs($user)
        ->put(route('lessons.update', $lesson), [
            'language_id' => $language->id,
            'slug' => $lesson->slug,
            'title' => 'New title',
            'level_id' => $lesson->level_id,
            'content' => $lesson->content,
        ]);

    $response->assertForbidden();
    expect($lesson->refresh()->title)->toBe('Old title');
});

test('a lesson can be updated', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();
    $lesson = Lesson::factory()->for($language)->create(['title' => 'Old title']);

    $response = $this
        ->actingAs($user)
        ->put(route('lessons.update', $lesson), [
            'language_id' => $language->id,
            'slug' => $lesson->slug,
            'title' => 'New title',
            'level_id' => $lesson->level_id,
            'content' => $lesson->content,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('lessons.index'));

    expect($lesson->refresh()->title)->toBe('New title');
});

test('updating a lesson syncs its prerequisites', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();
    $lesson = Lesson::factory()->for($language)->create();
    $oldPrerequisite = Lesson::factory()->for($language)->create();
    $newPrerequisite = Lesson::factory()->for($language)->create();
    $lesson->prerequisites()->attach($oldPrerequisite);

    $response = $this
        ->actingAs($user)
        ->put(route('lessons.update', $lesson), [
            'language_id' => $language->id,
            'slug' => $lesson->slug,
            'title' => $lesson->title,
            'level_id' => $lesson->level_id,
            'content' => $lesson->content,
            'prerequisite_ids' => [$newPrerequisite->id],
        ]);

    $response->assertSessionHasNoErrors();

    expect($lesson->prerequisites()->pluck('lessons.id')->all())->toBe([$newPrerequisite->id]);
});

test('a non-admin user cannot delete a lesson', function () {
    $user = User::factory()->create();
    $lesson = Lesson::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('lessons.destroy', $lesson));

    $response->assertForbidden();
    expect($lesson->fresh())->not->toBeNull();
});

test('a lesson can be deleted', function () {
    $user = User::factory()->admin()->create();
    $lesson = Lesson::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('lessons.destroy', $lesson));

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('lessons.index'));

    expect($lesson->fresh())->toBeNull();
});

test('deleting a lesson removes it from dependents prerequisites', function () {
    $user = User::factory()->admin()->create();
    $language = Language::factory()->create();
    $prerequisite = Lesson::factory()->for($language)->create();
    $dependent = Lesson::factory()->for($language)->create();
    $dependent->prerequisites()->attach($prerequisite);

    $this->actingAs($user)->delete(route('lessons.destroy', $prerequisite));

    expect($dependent->prerequisites()->count())->toBe(0);
});
