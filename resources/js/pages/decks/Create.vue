<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import DeckController from '@/actions/App/Http/Controllers/DeckController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { create, index } from '@/routes/decks';
import type { BreadcrumbItem, Language } from '@/types';

defineProps<{
    languages: Language[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Decks', href: index() },
            { title: 'Add deck', href: create() },
        ] satisfies BreadcrumbItem[],
    },
});

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <Head :title="$t('Add deck')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Add deck')"
            :description="$t('Add a new deck to organize your cards')"
        />

        <Form
            v-bind="DeckController.store.form()"
            class="max-w-xl space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="name">{{ $t('Name') }}</Label>
                <Input id="name" name="name" required />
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
                        :selected="language.id === user.language_id"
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
                        :selected="language.id === user.learning_language_id"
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
    </div>
</template>
