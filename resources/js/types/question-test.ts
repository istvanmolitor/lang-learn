import type { QuestionType } from '@/types/question';

export type TestQuestionOption = {
    id: number;
    text: string;
};

export type TestQuestion = {
    id: number;
    type: QuestionType;
    question: string;
    options?: TestQuestionOption[];
};

export type TestAnswer = {
    question_id: number;
    option_id?: number;
    answer?: string;
};

export type TestAnswerResult = {
    question_id: number;
    correct: boolean;
    correct_answer: string | null;
    correct_option_id: number | null;
};

export type TestResult = {
    results: TestAnswerResult[];
    score: number;
    total: number;
};
