<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import LanguageController from '@/actions/App/Http/Controllers/LanguageController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { create, index } from '@/routes/languages';
import type { BreadcrumbItem } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Languages', href: index() },
            { title: 'Add language', href: create() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Add language')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Add language')"
            :description="$t('Add a new language to the app')"
        />

        <Form
            v-bind="LanguageController.store.form()"
            class="max-w-xl space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="code">{{ $t('Code') }}</Label>
                <Input
                    id="code"
                    name="code"
                    required
                    placeholder="en"
                    class="max-w-32"
                />
                <InputError :message="errors.code" />
            </div>

            <div class="grid gap-2">
                <Label for="name">{{ $t('Name') }}</Label>
                <Input id="name" name="name" required placeholder="English" />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="native_name">{{ $t('Native name') }}</Label>
                <Input
                    id="native_name"
                    name="native_name"
                    required
                    placeholder="English"
                />
                <InputError :message="errors.native_name" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">{{ $t('Save') }}</Button>
            </div>
        </Form>
    </div>
</template>
