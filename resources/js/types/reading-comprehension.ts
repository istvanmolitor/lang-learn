import type { KnowledgeItem } from '@/types/knowledge-item';
import type { Language } from '@/types/language';

export type ReadingComprehension = {
    id: number;
    language_id: number | null;
    knowledge_item_id: number;
    title: string;
    content: string;
    language?: Language | null;
    knowledge_item?: KnowledgeItem;
    created_at: string;
    updated_at: string;
};
