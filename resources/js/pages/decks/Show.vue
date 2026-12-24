<script setup lang="ts">
import { Head, Link, useHttp } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { toast } from 'vue-sonner';
import CardReviewController from '@/actions/App/Http/Controllers/CardReviewController';
import DifficultyRating from '@/components/DifficultyRating.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Card as UiCard, CardContent } from '@/components/ui/card';
import { index } from '@/routes/decks';
import type { BreadcrumbItem, Card, Deck, Difficulty } from '@/types';

const props = defineProps<{
    deck: Deck;
    cards: Card[];
}>();

const { t } = useI18n();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Decks', href: index() },
            { title: 'Deck', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});

function shuffle<T>(items: T[]): T[] {
    const shuffled = [...items];

    for (let i = shuffled.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
    }

    return shuffled;
}

const queue = ref<Card[]>(shuffle(props.cards));
const currentIndex = ref(0);
const revealed = ref(false);
const submitting = ref(false);

const review = useHttp<{ difficulty: Difficulty | null }>({
    difficulty: null,
});

function reveal(): void {
    revealed.value = true;
}

function rate(difficulty: Difficulty): void {
    const card = queue.value[currentIndex.value];

    if (!card || submitting.value) {
        return;
    }

    submitting.value = true;
    review.difficulty = difficulty;

    review.post(CardReviewController.store.url(card), {
        onSuccess: () => {
            currentIndex.value++;
            revealed.value = false;
        },
        onError: () => {
            toast.error(t('Could not log the difficulty.'));
        },
        onFinish: () => {
            submitting.value = false;
        },
    });
}

function restart(): void {
    queue.value = shuffle(props.cards);
    currentIndex.value = 0;
    revealed.value = false;
}
</script>

<template>
    <Head :title="deck.name" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading :title="deck.name" :description="$t('Practice this deck')" />

        <div v-if="queue.length === 0" class="text-sm text-muted-foreground">
            {{ $t('This deck has no cards yet.') }}
        </div>

        <div
            v-else-if="currentIndex >= queue.length"
            class="flex flex-col items-start gap-4"
        >
            <p class="text-sm text-muted-foreground">
                {{ $t('You have reviewed all cards in this deck.') }}
            </p>
            <Button @click="restart">{{ $t('Practice again') }}</Button>
        </div>

        <div v-else class="flex max-w-md flex-col gap-4">
            <p class="text-sm text-muted-foreground">
                {{
                    $t('Card {current} of {total}', {
                        current: currentIndex + 1,
                        total: queue.length,
                    })
                }}
            </p>

            <UiCard>
                <CardContent
                    class="flex min-h-40 flex-col justify-center gap-4 text-center"
                >
                    <p class="text-lg font-medium">
                        {{ queue[currentIndex].front }}
                    </p>
                    <p v-if="revealed" class="text-lg text-muted-foreground">
                        {{ queue[currentIndex].back }}
                    </p>
                </CardContent>
            </UiCard>

            <Button v-if="!revealed" @click="reveal">
                {{ $t('Show answer') }}
            </Button>
            <DifficultyRating v-else :disabled="submitting" @rate="rate" />
        </div>

        <Link
            :href="index()"
            class="text-sm text-muted-foreground underline-offset-4 hover:underline"
        >
            {{ $t('Back to decks') }}
        </Link>
    </div>
</template>
