<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import DeckController from '@/actions/App/Http/Controllers/DeckController';
import Heading from '@/components/Heading.vue';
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
import { create, index, show } from '@/routes/decks';
import type { BreadcrumbItem, Deck } from '@/types';

defineProps<{
    decks: Deck[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Decks', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Decks')" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-center justify-between">
            <Heading
                :title="$t('Decks')"
                :description="$t('Organize your cards into decks')"
            />
            <Button as-child>
                <Link :href="create()">{{ $t('Add deck') }}</Link>
            </Button>
        </div>

        <div class="overflow-hidden rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left">
                    <tr>
                        <th class="px-4 py-2 font-medium">{{ $t('Name') }}</th>
                        <th class="px-4 py-2 font-medium">
                            {{ $t('Front language') }}
                        </th>
                        <th class="px-4 py-2 font-medium">
                            {{ $t('Back language') }}
                        </th>
                        <th class="px-4 py-2 font-medium">{{ $t('Cards') }}</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="deck in decks" :key="deck.id">
                        <td class="px-4 py-2">{{ deck.name }}</td>
                        <td class="px-4 py-2">
                            {{ deck.frontLanguage?.native_name }}
                        </td>
                        <td class="px-4 py-2">
                            {{ deck.backLanguage?.native_name }}
                        </td>
                        <td class="px-4 py-2">{{ deck.cards_count }}</td>
                        <td class="px-4 py-2 text-right">
                            <div class="flex justify-end gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <Link :href="show(deck)">
                                        {{ $t('Practice') }}
                                    </Link>
                                </Button>

                                <Button variant="outline" size="sm" as-child>
                                    <Link :href="DeckController.edit.url(deck)">
                                        {{ $t('Edit') }}
                                    </Link>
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
                                                DeckController.destroy.form(
                                                    deck,
                                                )
                                            "
                                            v-slot="{ processing }"
                                        >
                                            <DialogHeader class="space-y-3">
                                                <DialogTitle>
                                                    {{
                                                        $t('Delete {name}?', {
                                                            name: deck.name,
                                                        })
                                                    }}
                                                </DialogTitle>
                                                <DialogDescription>
                                                    {{
                                                        $t(
                                                            'This cannot be undone.',
                                                        )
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
                        </td>
                    </tr>
                    <tr v-if="decks.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-6 text-center text-muted-foreground"
                        >
                            {{ $t('No decks yet.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
