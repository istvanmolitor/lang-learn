<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import CardController from '@/actions/App/Http/Controllers/CardController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { create, index } from '@/routes/cards';
import type { BreadcrumbItem, Deck } from '@/types';

defineProps<{
    decks: Deck[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Cards', href: index() },
            { title: 'Add card', href: create() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Add card')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Add card')"
            :description="$t('Add a new word card')"
        />

        <Form
            v-bind="CardController.store.form()"
            class="max-w-xl space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="front">{{ $t('Front') }}</Label>
                <Input id="front" name="front" required />
                <InputError :message="errors.front" />
            </div>

            <div class="grid gap-2">
                <Label for="back">{{ $t('Back') }}</Label>
                <Input id="back" name="back" required />
                <InputError :message="errors.back" />
            </div>

            <div class="grid gap-2">
                <Label>{{ $t('Decks') }}</Label>
                <div class="space-y-2">
                    <div
                        v-for="deck in decks"
                        :key="deck.id"
                        class="flex items-center gap-2"
                    >
                        <Checkbox
                            :id="`deck-${deck.id}`"
                            name="deck_ids[]"
                            :value="deck.id"
                        />
                        <Label :for="`deck-${deck.id}`">{{ deck.name }}</Label>
                    </div>
                    <p
                        v-if="decks.length === 0"
                        class="text-sm text-muted-foreground"
                    >
                        {{ $t('No decks yet.') }}
                    </p>
                </div>
                <InputError :message="errors.deck_ids" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">{{ $t('Save') }}</Button>
            </div>
        </Form>
    </div>
</template>
