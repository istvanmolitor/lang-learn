<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import ReadingComprehensionController from '@/actions/App/Http/Controllers/ReadingComprehensionController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { create, index } from '@/routes/reading-comprehensions';
import type { BreadcrumbItem, Language } from '@/types';

defineProps<{
    languages: Language[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Reading comprehension', href: index() },
            { title: 'Add text', href: create() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Add text')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Add text')"
            :description="$t('Add a new reading comprehension text')"
        />

        <Form
            v-bind="ReadingComprehensionController.store.form()"
            class="max-w-xl space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="language_id">{{ $t('Language') }}</Label>
                <select
                    id="language_id"
                    name="language_id"
                    required
                    class="h-9 w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-xs outline-none md:text-sm dark:bg-input/30"
                >
                    <option value="">—</option>
                    <option
                        v-for="language in languages"
                        :key="language.id"
                        :value="language.id"
                    >
                        {{ language.native_name }}
                    </option>
                </select>
                <InputError :message="errors.language_id" />
            </div>

            <div class="grid gap-2">
                <Label for="title">{{ $t('Title') }}</Label>
                <Input id="title" name="title" required />
                <InputError :message="errors.title" />
            </div>

            <div class="grid gap-2">
                <Label for="content">{{ $t('Content') }}</Label>
                <textarea
                    id="content"
                    name="content"
                    rows="12"
                    required
                    class="w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none dark:bg-input/30"
                ></textarea>
                <InputError :message="errors.content" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">{{ $t('Save') }}</Button>
            </div>
        </Form>
    </div>
</template>
