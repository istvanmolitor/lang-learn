<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { CheckCircle2, Circle } from '@lucide/vue';
import { ref } from 'vue';
import QuestionController from '@/actions/App/Http/Controllers/QuestionController';
import QuestionForm from '@/components/QuestionForm.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { useAuth } from '@/composables/useAuth';
import type { Question } from '@/types';

const props = defineProps<{
    knowledgeItemId: number;
    questions: Question[];
}>();

const { isAdmin } = useAuth();

const showAddForm = ref(false);
const editingQuestionId = ref<number | null>(null);

function startEditing(question: Question): void {
    editingQuestionId.value = question.id;
}
</script>

<template>
    <div class="space-y-4">
        <ul class="space-y-3">
            <li
                v-for="question in questions"
                :key="question.id"
                class="rounded-lg border bg-card p-4"
            >
                <QuestionForm
                    v-if="editingQuestionId === question.id"
                    :id-prefix="`question-${question.id}-edit`"
                    :form-props="QuestionController.update.form(question)"
                    :submit-label="$t('Save')"
                    :initial-type="question.type"
                    :initial-question="question.question"
                    :initial-correct-answer="question.correct_answer"
                    :initial-options="
                        question.options?.map((option) => ({
                            text: option.text,
                            is_correct: option.is_correct,
                        }))
                    "
                >
                    <template #after>
                        <Button
                            type="button"
                            variant="secondary"
                            @click="editingQuestionId = null"
                        >
                            {{ $t('Cancel') }}
                        </Button>
                    </template>
                </QuestionForm>

                <div v-else class="space-y-2">
                    <div class="flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <Badge variant="outline">
                                {{
                                    question.type === 'multiple_choice'
                                        ? $t('Multiple choice')
                                        : $t('Free text')
                                }}
                            </Badge>
                            <p class="text-sm font-medium">
                                {{ question.question }}
                            </p>
                        </div>
                        <div v-if="isAdmin" class="flex shrink-0 gap-2">
                            <Button
                                variant="outline"
                                size="sm"
                                @click="startEditing(question)"
                            >
                                {{ $t('Edit') }}
                            </Button>

                            <Dialog>
                                <DialogTrigger as-child>
                                    <Button variant="destructive" size="sm">
                                        {{ $t('Delete') }}
                                    </Button>
                                </DialogTrigger>
                                <DialogContent>
                                    <Form
                                        v-bind="
                                            QuestionController.destroy.form(
                                                question,
                                            )
                                        "
                                        v-slot="{ processing }"
                                    >
                                        <DialogHeader class="space-y-3">
                                            <DialogTitle>
                                                {{
                                                    $t('Delete this question?')
                                                }}
                                            </DialogTitle>
                                            <DialogDescription>
                                                {{
                                                    $t('This cannot be undone.')
                                                }}
                                            </DialogDescription>
                                        </DialogHeader>

                                        <DialogFooter class="mt-4 gap-2">
                                            <DialogClose as-child>
                                                <Button variant="secondary">
                                                    {{ $t('Cancel') }}
                                                </Button>
                                            </DialogClose>
                                            <Button
                                                type="submit"
                                                variant="destructive"
                                                :disabled="processing"
                                            >
                                                {{ $t('Delete') }}
                                            </Button>
                                        </DialogFooter>
                                    </Form>
                                </DialogContent>
                            </Dialog>
                        </div>
                    </div>

                    <ul
                        v-if="question.type === 'multiple_choice'"
                        class="space-y-1"
                    >
                        <li
                            v-for="option in question.options"
                            :key="option.id"
                            class="flex items-center gap-2 text-sm"
                        >
                            <CheckCircle2
                                v-if="option.is_correct"
                                class="size-4 text-green-600"
                            />
                            <Circle
                                v-else
                                class="size-4 text-muted-foreground"
                            />
                            {{ option.text }}
                        </li>
                    </ul>
                    <p v-else class="text-sm text-muted-foreground">
                        {{ $t('Correct answer:') }}
                        {{ question.correct_answer }}
                    </p>
                </div>
            </li>
            <li
                v-if="questions.length === 0"
                class="text-sm text-muted-foreground"
            >
                {{ $t('No questions yet.') }}
            </li>
        </ul>

        <template v-if="isAdmin">
            <div v-if="showAddForm" class="rounded-lg border bg-card p-4">
                <QuestionForm
                    id-prefix="question-new"
                    :form-props="QuestionController.store.form(knowledgeItemId)"
                    :submit-label="$t('Add question')"
                >
                    <template #after>
                        <Button
                            type="button"
                            variant="secondary"
                            @click="showAddForm = false"
                        >
                            {{ $t('Cancel') }}
                        </Button>
                    </template>
                </QuestionForm>
            </div>
            <Button
                v-else
                type="button"
                variant="outline"
                size="sm"
                @click="showAddForm = true"
            >
                {{ $t('Add question') }}
            </Button>
        </template>
    </div>
</template>
