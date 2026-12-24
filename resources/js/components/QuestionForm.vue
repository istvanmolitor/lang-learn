<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { QuestionType } from '@/types';

const props = withDefaults(
    defineProps<{
        formProps: Record<string, unknown>;
        idPrefix: string;
        submitLabel: string;
        initialType?: QuestionType;
        initialQuestion?: string;
        initialCorrectAnswer?: string | null;
        initialOptions?: { text: string; is_correct: boolean }[];
    }>(),
    {
        initialType: 'multiple_choice',
        initialQuestion: '',
        initialCorrectAnswer: null,
        initialOptions: () => [
            { text: '', is_correct: false },
            { text: '', is_correct: false },
        ],
    },
);

const type = ref<QuestionType>(props.initialType);
const options = ref(props.initialOptions.map((option) => ({ ...option })));

function addOption(): void {
    options.value.push({ text: '', is_correct: false });
}

function removeOption(index: number): void {
    options.value.splice(index, 1);
}
</script>

<template>
    <Form v-bind="formProps" v-slot="{ errors, processing }" class="space-y-4">
        <div class="grid gap-2">
            <Label :for="`${idPrefix}-type`">{{ $t('Type') }}</Label>
            <select
                :id="`${idPrefix}-type`"
                v-model="type"
                name="type"
                required
                class="h-9 w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-xs outline-none md:text-sm dark:bg-input/30"
            >
                <option value="multiple_choice">
                    {{ $t('Multiple choice') }}
                </option>
                <option value="free_text">{{ $t('Free text') }}</option>
            </select>
            <InputError :message="errors.type" />
        </div>

        <div class="grid gap-2">
            <Label :for="`${idPrefix}-question`">{{ $t('Question') }}</Label>
            <textarea
                :id="`${idPrefix}-question`"
                name="question"
                rows="2"
                required
                class="w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none dark:bg-input/30"
                v-text="initialQuestion"
            ></textarea>
            <InputError :message="errors.question" />
        </div>

        <div v-if="type === 'free_text'" class="grid gap-2">
            <Label :for="`${idPrefix}-correct-answer`">{{
                $t('Correct answer')
            }}</Label>
            <Input
                :id="`${idPrefix}-correct-answer`"
                name="correct_answer"
                :default-value="initialCorrectAnswer ?? ''"
            />
            <InputError :message="errors.correct_answer" />
        </div>

        <div v-else class="grid gap-2">
            <Label>{{ $t('Options') }}</Label>
            <div
                v-for="(option, index) in options"
                :key="index"
                class="flex items-center gap-2"
            >
                <Checkbox
                    :id="`${idPrefix}-option-${index}-correct`"
                    v-model="option.is_correct"
                    :name="`options[${index}][is_correct]`"
                    value="1"
                />
                <Input
                    v-model="option.text"
                    :name="`options[${index}][text]`"
                    :placeholder="$t('Option text')"
                    class="flex-1"
                />
                <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    :disabled="options.length <= 2"
                    @click="removeOption(index)"
                >
                    {{ $t('Remove') }}
                </Button>
            </div>
            <Button
                type="button"
                variant="outline"
                size="sm"
                class="self-start"
                @click="addOption"
            >
                {{ $t('Add option') }}
            </Button>
            <InputError :message="errors.options" />
        </div>

        <div class="flex items-center gap-2">
            <Button :disabled="processing">{{ submitLabel }}</Button>
            <slot name="after" />
        </div>
    </Form>
</template>
