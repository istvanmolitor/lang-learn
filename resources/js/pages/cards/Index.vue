<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import CardController from '@/actions/App/Http/Controllers/CardController';
import Heading from '@/components/Heading.vue';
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
import { create, index } from '@/routes/cards';
import type { BreadcrumbItem, Card } from '@/types';

defineProps<{
    cards: Card[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Cards', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Cards')" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-center justify-between">
            <Heading
                :title="$t('Cards')"
                :description="$t('Manage your word cards')"
            />
            <Button as-child>
                <Link :href="create()">{{ $t('Add card') }}</Link>
            </Button>
        </div>

        <div class="overflow-hidden rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left">
                    <tr>
                        <th class="px-4 py-2 font-medium">{{ $t('Front') }}</th>
                        <th class="px-4 py-2 font-medium">{{ $t('Back') }}</th>
                        <th class="px-4 py-2 font-medium">{{ $t('Decks') }}</th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="card in cards" :key="card.id">
                        <td class="px-4 py-2">{{ card.front }}</td>
                        <td class="px-4 py-2">{{ card.back }}</td>
                        <td class="px-4 py-2">
                            <div class="flex flex-wrap gap-1">
                                <Badge
                                    v-for="deck in card.decks"
                                    :key="deck.id"
                                    variant="secondary"
                                >
                                    {{ deck.name }}
                                </Badge>
                            </div>
                        </td>
                        <td class="px-4 py-2 text-right">
                            <div class="flex justify-end gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <Link :href="CardController.edit.url(card)">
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
                                                CardController.destroy.form(
                                                    card,
                                                )
                                            "
                                            v-slot="{ processing }"
                                        >
                                            <DialogHeader class="space-y-3">
                                                <DialogTitle>
                                                    {{
                                                        $t('Delete {name}?', {
                                                            name: card.front,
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
                    <tr v-if="cards.length === 0">
                        <td
                            colspan="4"
                            class="px-4 py-6 text-center text-muted-foreground"
                        >
                            {{ $t('No cards yet.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
