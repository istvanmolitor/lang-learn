import type { Language } from '@/types/language';

export type Deck = {
    id: number;
    name: string;
    front_language_id: number | null;
    back_language_id: number | null;
    frontLanguage?: Language | null;
    backLanguage?: Language | null;
    cards_count?: number;
    created_at: string;
    updated_at: string;
};
