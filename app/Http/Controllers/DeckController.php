<?php

namespace App\Http\Controllers;

use App\Http\Requests\Deck\StoreDeckRequest;
use App\Http\Requests\Deck\UpdateDeckRequest;
use App\Models\Deck;
use App\Models\Language;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DeckController extends Controller
{
    /**
     * Display a listing of the decks.
     */
    public function index(): Response
    {
        return Inertia::render('decks/Index', [
            'decks' => Auth::user()->decks()
                ->withCount('cards')
                ->with(['frontLanguage', 'backLanguage'])
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Display the specified deck for practice.
     */
    public function show(Deck $deck): Response
    {
        Gate::authorize('view', $deck);

        return Inertia::render('decks/Show', [
            'deck' => $deck->load(['frontLanguage', 'backLanguage']),
            'cards' => $deck->cards()->get(['cards.id', 'cards.front', 'cards.back']),
        ]);
    }

    /**
     * Show the form for creating a new deck.
     */
    public function create(): Response
    {
        return Inertia::render('decks/Create', [
            'languages' => Language::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created deck.
     */
    public function store(StoreDeckRequest $request): RedirectResponse
    {
        Auth::user()->decks()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Deck created.')]);

        return to_route('decks.index');
    }

    /**
     * Show the form for editing a deck.
     */
    public function edit(Deck $deck): Response
    {
        Gate::authorize('update', $deck);

        return Inertia::render('decks/Edit', [
            'deck' => $deck,
            'languages' => Language::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified deck.
     */
    public function update(UpdateDeckRequest $request, Deck $deck): RedirectResponse
    {
        Gate::authorize('update', $deck);

        $deck->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Deck updated.')]);

        return to_route('decks.index');
    }

    /**
     * Remove the specified deck.
     */
    public function destroy(Deck $deck): RedirectResponse
    {
        Gate::authorize('delete', $deck);

        $deck->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Deck deleted.')]);

        return to_route('decks.index');
    }
}
