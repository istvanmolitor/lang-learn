<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import DeckController from '@/actions/App/Http/Controllers/DeckController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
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
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { index } from '@/routes/decks';
import type { BreadcrumbItem, Deck, Language } from '@/types';

defineProps<{
    deck: Deck;
    languages: Language[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Decks', href: index() },
            { title: 'Edit deck', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Edit deck')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Edit deck')"
            :description="$t('Update the {name} deck', { name: deck.name })"
        />

        <Form
            v-bind="DeckController.update.form(deck)"
            class="max-w-xl space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="name">{{ $t('Name') }}</Label>
                <Input
                    id="name"
                    name="name"
                    required
                    :default-value="deck.name"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="front_language_id">{{
                    $t('Front language')
                }}</Label>
                <select
                    id="front_language_id"
                    name="front_language_id"
                    required
                    class="h-9 w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-xs outline-none md:text-sm dark:bg-input/30"
                >
                    <option value="">—</option>
                    <option
                        v-for="language in languages"
                        :key="language.id"
                        :value="language.id"
                        :selected="language.id === deck.front_language_id"
                    >
                        {{ language.native_name }}
                    </option>
                </select>
                <InputError :message="errors.front_language_id" />
            </div>

            <div class="grid gap-2">
                <Label for="back_language_id">{{ $t('Back language') }}</Label>
                <select
                    id="back_language_id"
                    name="back_language_id"
                    required
                    class="h-9 w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-xs outline-none md:text-sm dark:bg-input/30"
                >
                    <option value="">—</option>
                    <option
                        v-for="language in languages"
                        :key="language.id"
                        :value="language.id"
                        :selected="language.id === deck.back_language_id"
                    >
                        {{ language.native_name }}
                    </option>
                </select>
                <InputError :message="errors.back_language_id" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">{{ $t('Save') }}</Button>
            </div>
        </Form>

        <div
            class="max-w-xl space-y-4 rounded-lg border border-red-100 bg-red-50 p-4 dark:border-red-200/10 dark:bg-red-700/10"
        >
            <div class="relative space-y-0.5 text-red-600 dark:text-red-100">
                <p class="font-medium">{{ $t('Delete deck') }}</p>
                <p class="text-sm">
                    {{ $t('Cards in this deck will not be deleted.') }}
                </p>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button variant="destructive">{{
                        $t('Delete deck')
                    }}</Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="DeckController.destroy.form(deck)"
                        v-slot="{ processing: deleting }"
                    >
                        <DialogHeader class="space-y-3">
                            <DialogTitle>
                                {{ $t('Delete {name}?', { name: deck.name }) }}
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
