<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReadingComprehension\StoreReadingComprehensionRequest;
use App\Http\Requests\ReadingComprehension\UpdateReadingComprehensionRequest;
use App\Models\KnowledgeItem;
use App\Models\Language;
use App\Models\ReadingComprehension;
use Illuminate\Http\RedirectResponse;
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
        return Inertia::render('reading-comprehensions/Create', [
            'languages' => Language::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created reading comprehension text.
     */
    public function store(StoreReadingComprehensionRequest $request): RedirectResponse
    {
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
        return Inertia::render('reading-comprehensions/Show', [
            'readingComprehension' => $readingComprehension->load([
                'language:id,name,native_name',
                'knowledgeItem.questions.options',
            ]),
        ]);
    }

    /**
     * Show the form for editing a reading comprehension text.
     */
    public function edit(ReadingComprehension $readingComprehension): Response
    {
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
        $readingComprehension->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Reading comprehension text updated.')]);

        return to_route('reading-comprehensions.index');
    }

    /**
     * Remove the specified reading comprehension text.
     */
    public function destroy(ReadingComprehension $readingComprehension): RedirectResponse
    {
        $readingComprehension->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Reading comprehension text deleted.')]);

        return to_route('reading-comprehensions.index');
    }
}
