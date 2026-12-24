import type { Question } from '@/types/question';

export type KnowledgeItem = {
    id: number;
    questions?: Question[];
};
