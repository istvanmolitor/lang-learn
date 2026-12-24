import type { Language } from '@/types/language';

export type Lesson = {
    id: number;
    language_id: number;
    slug: string;
    title: string;
    level: string;
    position: number;
    content: string;
    language?: Language;
    prerequisites?: Lesson[];
    prerequisites_count?: number;
    dependents?: Lesson[];
    created_at: string;
    updated_at: string;
};
