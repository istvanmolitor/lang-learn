<?php

namespace App\Http\Controllers;

use App\Http\Requests\Card\StoreCardRequest;
use App\Http\Requests\Card\UpdateCardRequest;
use App\Models\Card;
use App\Models\KnowledgeItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CardController extends Controller
{
    /**
     * Display a listing of the cards.
     */
    public function index(): Response
    {
        return Inertia::render('cards/Index', [
            'cards' => Auth::user()->cards()->with('decks:id,name')->orderBy('front')->get(),
        ]);
    }

    /**
     * Show the form for creating a new card.
     */
    public function create(): Response
    {
        return Inertia::render('cards/Create', [
            'decks' => Auth::user()->decks()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created card.
     */
    public function store(StoreCardRequest $request): RedirectResponse
    {
        $card = Auth::user()->cards()->create([
            ...$request->safe()->only(['front', 'back']),
            'knowledge_item_id' => KnowledgeItem::query()->create()->id,
        ]);

        $card->decks()->sync($request->safe()->input('deck_ids', []));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Card created.')]);

        return to_route('cards.index');
    }

    /**
     * Show the form for editing a card.
     */
    public function edit(Card $card): Response
    {
        Gate::authorize('update', $card);

        return Inertia::render('cards/Edit', [
            'card' => $card->load('decks:id'),
            'decks' => Auth::user()->decks()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified card.
     */
    public function update(UpdateCardRequest $request, Card $card): RedirectResponse
    {
        Gate::authorize('update', $card);

        $card->update($request->safe()->only(['front', 'back']));

        $card->decks()->sync($request->safe()->input('deck_ids', []));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Card updated.')]);

        return to_route('cards.index');
    }

    /**
     * Remove the specified card.
     */
    public function destroy(Card $card): RedirectResponse
    {
        Gate::authorize('delete', $card);

        $card->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Card deleted.')]);

        return to_route('cards.index');
    }
}
