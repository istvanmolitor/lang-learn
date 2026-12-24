<script setup lang="ts">
import { useHttp } from '@inertiajs/vue3';
import { CheckCircle2, XCircle } from '@lucide/vue';
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { toast } from 'vue-sonner';
import QuestionTestController from '@/actions/App/Http/Controllers/QuestionTestController';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { TestAnswer, TestQuestion, TestResult } from '@/types';

const props = defineProps<{
    knowledgeItemId: number;
    questions: TestQuestion[];
}>();

const { t } = useI18n();

const answers = ref<Record<number, TestAnswer>>(
    Object.fromEntries(
        props.questions.map((question) => [
            question.id,
            { question_id: question.id },
        ]),
    ),
);

const http = useHttp<{ answers: TestAnswer[] }, TestResult>({ answers: [] });
const result = ref<TestResult | null>(null);

const scoreLabel = computed(() =>
    result.value
        ? t('{score} / {total} correct', {
              score: result.value.score,
              total: result.value.total,
          })
        : '',
);

function resultFor(questionId: number) {
    return result.value?.results.find(
        (item) => item.question_id === questionId,
    );
}

function submit(): void {
    http.answers = Object.values(answers.value);

    http.post(QuestionTestController.store.url(props.knowledgeItemId), {
        onSuccess: (response) => {
            result.value = response;
        },
        onError: () => {
            toast.error(t('Could not submit the test.'));
        },
    });
}

function retry(): void {
    result.value = null;
}
</script>

<template>
    <form class="space-y-4" @submit.prevent="submit">
        <div
            v-if="result"
            class="rounded-lg border bg-card p-4 text-sm font-medium"
        >
            {{ scoreLabel }}
        </div>

        <ul class="space-y-3">
            <li
                v-for="question in questions"
                :key="question.id"
                class="rounded-lg border bg-card p-4"
            >
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-4">
                        <p class="text-sm font-medium">
                            {{ question.question }}
                        </p>
                        <component
                            :is="
                                resultFor(question.id)?.correct
                                    ? CheckCircle2
                                    : XCircle
                            "
                            v-if="resultFor(question.id)"
                            class="size-5 shrink-0"
                            :class="
                                resultFor(question.id)?.correct
                                    ? 'text-green-600'
                                    : 'text-destructive'
                            "
                        />
                    </div>

                    <div
                        v-if="question.type === 'multiple_choice'"
                        class="space-y-2"
                    >
                        <label
                            v-for="option in question.options"
                            :key="option.id"
                            class="flex items-center gap-2 text-sm"
                        >
                            <input
                                v-model.number="answers[question.id].option_id"
                                type="radio"
                                :name="`question-${question.id}`"
                                :value="option.id"
                                :disabled="!!result"
                                class="size-4"
                            />
                            {{ option.text }}
                        </label>
                        <p
                            v-if="
                                resultFor(question.id) &&
                                !resultFor(question.id)?.correct
                            "
                            class="text-sm text-muted-foreground"
                        >
                            {{ $t('Correct answer:') }}
                            {{
                                question.options?.find(
                                    (option) =>
                                        option.id ===
                                        resultFor(question.id)
                                            ?.correct_option_id,
                                )?.text
                            }}
                        </p>
                    </div>

                    <div v-else class="space-y-2">
                        <Label
                            :for="`question-${question.id}-answer`"
                            class="sr-only"
                        >
                            {{ question.question }}
                        </Label>
                        <Input
                            :id="`question-${question.id}-answer`"
                            v-model="answers[question.id].answer"
                            type="text"
                            :disabled="!!result"
                        />
                        <p
                            v-if="
                                resultFor(question.id) &&
                                !resultFor(question.id)?.correct
                            "
                            class="text-sm text-muted-foreground"
                        >
                            {{ $t('Correct answer:') }}
                            {{ resultFor(question.id)?.correct_answer }}
                        </p>
                    </div>
                </div>
            </li>
            <li
                v-if="questions.length === 0"
                class="text-sm text-muted-foreground"
            >
                {{ $t('No questions yet.') }}
            </li>
        </ul>

        <div v-if="questions.length > 0" class="flex gap-2">
            <Button v-if="!result" type="submit" :disabled="http.processing">
                {{ $t('Submit') }}
            </Button>
            <Button v-else type="button" variant="outline" @click="retry">
                {{ $t('Retry') }}
            </Button>
        </div>
    </form>
</template>
