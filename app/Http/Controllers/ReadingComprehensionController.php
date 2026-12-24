<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReadingComprehension\StoreReadingComprehensionRequest;
use App\Http\Requests\ReadingComprehension\UpdateReadingComprehensionRequest;
use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\Question;
use App\Models\ReadingComprehension;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ReadingComprehensionController extends Controller
{
    /**
     * Display a listing of the reading comprehension texts.
     */
    public function index(): Response
    {
        return Inertia::render('reading-comprehensions/Index', [
            'readingComprehensions' => ReadingComprehension::query()
                ->with('language:id,name,native_name')
                ->orderBy('title')
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new reading comprehension text.
     */
    public function create(): Response
    {
        Gate::authorize('create', ReadingComprehension::class);

        return Inertia::render('reading-comprehensions/Create', [
            'languages' => Language::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created reading comprehension text.
     */
    public function store(StoreReadingComprehensionRequest $request): RedirectResponse
    {
        Gate::authorize('create', ReadingComprehension::class);

        ReadingComprehension::query()->create([
            ...$request->validated(),
            'knowledge_item_id' => KnowledgeItem::query()->create()->id,
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Reading comprehension text created.')]);

        return to_route('reading-comprehensions.index');
    }

    /**
     * Display the specified reading comprehension text.
     */
    public function show(ReadingComprehension $readingComprehension): Response
    {
        $questionsRelation = Auth::user()->isAdmin()
            ? 'knowledgeItem.questions.options'
            : 'knowledgeItem.questions:id,knowledge_item_id,type,question';

        return Inertia::render('reading-comprehensions/Show', [
            'readingComprehension' => $readingComprehension->load([
                'language:id,name,native_name',
                $questionsRelation,
            ]),
        ]);
    }

    /**
     * Display the test for the specified reading comprehension's questions.
     */
    public function test(ReadingComprehension $readingComprehension): Response
    {
        return Inertia::render('reading-comprehensions/Test', [
            'readingComprehension' => $readingComprehension->only(['id', 'knowledge_item_id', 'title']),
            'questions' => Question::query()
                ->where('knowledge_item_id', $readingComprehension->knowledge_item_id)
                ->with('options:id,question_id,text')
                ->get(['id', 'knowledge_item_id', 'type', 'question']),
        ]);
    }

    /**
     * Show the form for editing a reading comprehension text.
     */
    public function edit(ReadingComprehension $readingComprehension): Response
    {
        Gate::authorize('update', $readingComprehension);

        return Inertia::render('reading-comprehensions/Edit', [
            'readingComprehension' => $readingComprehension,
            'languages' => Language::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified reading comprehension text.
     */
    public function update(UpdateReadingComprehensionRequest $request, ReadingComprehension $readingComprehension): RedirectResponse
    {
        Gate::authorize('update', $readingComprehension);

        $readingComprehension->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Reading comprehension text updated.')]);

        return to_route('reading-comprehensions.index');
    }

    /**
     * Remove the specified reading comprehension text.
     */
    public function destroy(ReadingComprehension $readingComprehension): RedirectResponse
    {
        Gate::authorize('delete', $readingComprehension);

        $readingComprehension->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Reading comprehension text deleted.')]);

        return to_route('reading-comprehensions.index');
    }
}
