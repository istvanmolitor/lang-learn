<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import LanguageController from '@/actions/App/Http/Controllers/LanguageController';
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
import { index } from '@/routes/languages';
import type { BreadcrumbItem, Language } from '@/types';

defineProps<{
    language: Language;
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Languages', href: index() },
            { title: 'Edit language', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Edit language')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Edit language')"
            :description="
                $t('Update the {name} language', { name: language.name })
            "
        />

        <Form
            v-bind="LanguageController.update.form(language)"
            class="max-w-xl space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="code">{{ $t('Code') }}</Label>
                <Input
                    id="code"
                    name="code"
                    required
                    :default-value="language.code"
                    class="max-w-32"
                />
                <InputError :message="errors.code" />
            </div>

            <div class="grid gap-2">
                <Label for="name">{{ $t('Name') }}</Label>
                <Input
                    id="name"
                    name="name"
                    required
                    :default-value="language.name"
                />
                <InputError :message="errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="native_name">{{ $t('Native name') }}</Label>
                <Input
                    id="native_name"
                    name="native_name"
                    required
                    :default-value="language.native_name"
                />
                <InputError :message="errors.native_name" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">{{ $t('Save') }}</Button>
            </div>
        </Form>

        <div
            class="max-w-xl space-y-4 rounded-lg border border-red-100 bg-red-50 p-4 dark:border-red-200/10 dark:bg-red-700/10"
        >
            <div class="relative space-y-0.5 text-red-600 dark:text-red-100">
                <p class="font-medium">{{ $t('Delete language') }}</p>
                <p class="text-sm">
                    {{
                        $t(
                            'Users with this as their native or learning language will have it unset.',
                        )
                    }}
                </p>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button variant="destructive">{{
                        $t('Delete language')
                    }}</Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="LanguageController.destroy.form(language)"
                        v-slot="{ processing: deleting }"
                    >
                        <DialogHeader class="space-y-3">
                            <DialogTitle>
                                {{
                                    $t('Delete {name}?', {
                                        name: language.name,
                                    })
                                }}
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
