<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import CardController from '@/actions/App/Http/Controllers/CardController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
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
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index } from '@/routes/cards';
import type { BreadcrumbItem, Card, Deck } from '@/types';

const props = defineProps<{
    card: Card;
    decks: Deck[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Cards', href: index() },
            { title: 'Edit card', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});

const cardDeckIds = props.card.decks?.map((deck) => deck.id) ?? [];
</script>

<template>
    <Head :title="$t('Edit card')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Edit card')"
            :description="$t('Update the {name} card', { name: card.front })"
        />

        <Form
            v-bind="CardController.update.form(card)"
            class="max-w-xl space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="front">{{ $t('Front') }}</Label>
                <Input
                    id="front"
                    name="front"
                    required
                    :default-value="card.front"
                />
                <InputError :message="errors.front" />
            </div>

            <div class="grid gap-2">
                <Label for="back">{{ $t('Back') }}</Label>
                <Input
                    id="back"
                    name="back"
                    required
                    :default-value="card.back"
                />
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
                            :default-value="cardDeckIds.includes(deck.id)"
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

        <div
            class="max-w-xl space-y-4 rounded-lg border border-red-100 bg-red-50 p-4 dark:border-red-200/10 dark:bg-red-700/10"
        >
            <div class="relative space-y-0.5 text-red-600 dark:text-red-100">
                <p class="font-medium">{{ $t('Delete card') }}</p>
                <p class="text-sm">{{ $t('This cannot be undone.') }}</p>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button variant="destructive">{{
                        $t('Delete card')
                    }}</Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="CardController.destroy.form(card)"
                        v-slot="{ processing: deleting }"
                    >
                        <DialogHeader class="space-y-3">
                            <DialogTitle>
                                {{ $t('Delete {name}?', { name: card.front }) }}
                            </DialogTitle>
                            <DialogDescription>
                                {{ $t('This cannot be undone.') }}
                            </DialogDescription>
                        </DialogHeader>

                        <DialogFooter class="mt-4 gap-2">
                            <DialogClose as-child>
                                <Button variant="secondary">{{
                                    $t('Cancel')
                                }}</Button>
                            </DialogClose>
                            <Button
                                type="submit"
                                variant="destructive"
                                :disabled="deleting"
                            >
                                {{ $t('Delete') }}
                            </Button>
                        </DialogFooter>
                    </Form>
                </DialogContent>
            </Dialog>
        </div>
    </div>
</template>
