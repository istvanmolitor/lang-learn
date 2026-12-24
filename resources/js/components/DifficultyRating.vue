<script setup lang="ts">
import { Button } from '@/components/ui/button';
import type { ButtonVariants } from '@/components/ui/button';
import type { Difficulty } from '@/types';

withDefaults(
    defineProps<{
        disabled?: boolean;
    }>(),
    {
        disabled: false,
    },
);

const emit = defineEmits<{
    rate: [difficulty: Difficulty];
}>();

const options: {
    value: Difficulty;
    label: string;
    variant: ButtonVariants['variant'];
}[] = [
    { value: 'again', label: 'Again', variant: 'destructive' },
    { value: 'hard', label: 'Hard', variant: 'outline' },
    { value: 'good', label: 'Good', variant: 'secondary' },
    { value: 'easy', label: 'Easy', variant: 'default' },
];
</script>

<template>
    <div class="flex flex-wrap gap-2">
        <Button
            v-for="option in options"
            :key="option.value"
            type="button"
            :variant="option.variant"
            :disabled="disabled"
            @click="emit('rate', option.value)"
        >
            {{ $t(option.label) }}
        </Button>
    </div>
</template>
