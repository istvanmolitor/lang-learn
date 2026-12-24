import type { Deck } from '@/types/deck';

export type Card = {
    id: number;
    knowledge_item_id: number;
    front: string;
    back: string;
    decks?: Deck[];
    created_at: string;
    updated_at: string;
};
