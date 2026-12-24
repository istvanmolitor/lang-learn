import type { KnowledgeItem } from '@/types/knowledge-item';
import type { Language } from '@/types/language';
import type { Level } from '@/types/level';

export type Lesson = {
    id: number;
    language_id: number;
    knowledge_item_id: number;
    level_id: number | null;
    slug: string;
    title: string;
    position: number;
    content: string;
    language?: Language;
    level?: Level | null;
    prerequisites?: Lesson[];
    prerequisites_count?: number;
    dependents?: Lesson[];
    knowledge_item?: KnowledgeItem;
    created_at: string;
    updated_at: string;
};
