<?php

namespace App\Http\Controllers;

use App\Http\Requests\Lesson\StoreLessonRequest;
use App\Http\Requests\Lesson\UpdateLessonRequest;
use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\Lesson;
use App\Models\Level;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class LessonController extends Controller
{
    /**
     * Display a listing of the lessons.
     */
    public function index(): Response
    {
        return Inertia::render('lessons/Index', [
            'lessons' => Lesson::query()
                ->with(['language:id,name,native_name', 'level:id,code,name'])
                ->withCount('prerequisites')
                ->orderBy('position')
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new lesson.
     */
    public function create(): Response
    {
        Gate::authorize('create', Lesson::class);

        return Inertia::render('lessons/Create', [
            'languages' => Language::query()->orderBy('name')->get(),
            'lessons' => Lesson::query()->orderBy('position')->get(['id', 'slug', 'title']),
            'levels' => Level::query()->orderBy('code')->get(),
        ]);
    }

    /**
     * Store a newly created lesson.
     */
    public function store(StoreLessonRequest $request): RedirectResponse
    {
        Gate::authorize('create', Lesson::class);

        $lesson = Lesson::query()->create([
            ...$request->safe()->except('prerequisite_ids'),
            'knowledge_item_id' => KnowledgeItem::query()->create()->id,
        ]);

        $lesson->prerequisites()->sync($request->safe()->input('prerequisite_ids', []));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Lesson created.')]);

        return to_route('lessons.index');
    }

    /**
     * Display the specified lesson.
     */
    public function show(Lesson $lesson): Response
    {
        $questionsRelation = Auth::user()->isAdmin()
            ? 'knowledgeItem.questions.options'
            : 'knowledgeItem.questions:id,knowledge_item_id,type,question';

        return Inertia::render('lessons/Show', [
            'lesson' => $lesson->load([
                'language:id,name,native_name',
                'level:id,code,name',
                'prerequisites:id,slug,title',
                'dependents:id,slug,title',
                $questionsRelation,
            ]),
        ]);
    }

    /**
     * Display the test for the specified lesson's check questions.
     */
    public function test(Lesson $lesson): Response
    {
        return Inertia::render('lessons/Test', [
            'lesson' => $lesson->only(['id', 'knowledge_item_id', 'title', 'slug']),
            'questions' => Question::query()
                ->where('knowledge_item_id', $lesson->knowledge_item_id)
                ->with('options:id,question_id,text')
                ->get(['id', 'knowledge_item_id', 'type', 'question']),
        ]);
    }

    /**
     * Show the form for editing a lesson.
     */
    public function edit(Lesson $lesson): Response
    {
        Gate::authorize('update', $lesson);

        return Inertia::render('lessons/Edit', [
            'lesson' => $lesson->load('prerequisites:id'),
            'languages' => Language::query()->orderBy('name')->get(),
            'lessons' => Lesson::query()
                ->where('id', '!=', $lesson->id)
                ->orderBy('position')
                ->get(['id', 'slug', 'title']),
            'levels' => Level::query()->orderBy('code')->get(),
        ]);
    }

    /**
     * Update the specified lesson.
     */
    public function update(UpdateLessonRequest $request, Lesson $lesson): RedirectResponse
    {
        Gate::authorize('update', $lesson);

        $lesson->update($request->safe()->except('prerequisite_ids'));

        $lesson->prerequisites()->sync($request->safe()->input('prerequisite_ids', []));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Lesson updated.')]);

        return to_route('lessons.index');
    }

    /**
     * Remove the specified lesson.
     */
    public function destroy(Lesson $lesson): RedirectResponse
    {
        Gate::authorize('delete', $lesson);

        $lesson->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Lesson deleted.')]);

        return to_route('lessons.index');
    }
}
