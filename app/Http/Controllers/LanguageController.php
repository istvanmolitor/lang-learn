<?php

namespace App\Http\Controllers;

use App\Http\Requests\Language\StoreLanguageRequest;
use App\Http\Requests\Language\UpdateLanguageRequest;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class LanguageController extends Controller
{
    /**
     * Display a listing of the languages.
     */
    public function index(): Response
    {
        return Inertia::render('languages/Index', [
            'languages' => Language::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new language.
     */
    public function create(): Response
    {
        return Inertia::render('languages/Create');
    }

    /**
     * Store a newly created language.
     */
    public function store(StoreLanguageRequest $request): RedirectResponse
    {
        Language::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Language created.')]);

        return to_route('languages.index');
    }

    /**
     * Show the form for editing a language.
     */
    public function edit(Language $language): Response
    {
        return Inertia::render('languages/Edit', [
            'language' => $language,
        ]);
    }

    /**
     * Update the specified language.
     */
    public function update(UpdateLanguageRequest $request, Language $language): RedirectResponse
    {
        $language->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Language updated.')]);

        return to_route('languages.index');
    }

    /**
     * Remove the specified language.
     */
    public function destroy(Language $language): RedirectResponse
    {
        $language->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Language deleted.')]);

        return to_route('languages.index');
    }
}
