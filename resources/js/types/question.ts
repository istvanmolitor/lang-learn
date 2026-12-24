import type { QuestionOption } from '@/types/question-option';

export type QuestionType = 'multiple_choice' | 'free_text';

export type Question = {
    id: number;
    knowledge_item_id: number;
    type: QuestionType;
    question: string;
    correct_answer: string | null;
    options?: QuestionOption[];
    created_at: string;
    updated_at: string;
};
