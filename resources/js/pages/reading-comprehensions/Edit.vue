<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import ReadingComprehensionController from '@/actions/App/Http/Controllers/ReadingComprehensionController';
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
import { index } from '@/routes/reading-comprehensions';
import type { BreadcrumbItem, Language, ReadingComprehension } from '@/types';

const props = defineProps<{
    readingComprehension: ReadingComprehension;
    languages: Language[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Reading comprehension', href: index() },
            { title: 'Edit text', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Edit text')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Edit text')"
            :description="
                $t('Update the {name} text', {
                    name: readingComprehension.title,
                })
            "
        />

        <Form
            v-bind="
                ReadingComprehensionController.update.form(readingComprehension)
            "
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
                        :selected="
                            language.id === readingComprehension.language_id
                        "
                    >
                        {{ language.native_name }}
                    </option>
                </select>
                <InputError :message="errors.language_id" />
            </div>

            <div class="grid gap-2">
                <Label for="title">{{ $t('Title') }}</Label>
                <Input
                    id="title"
                    name="title"
                    required
                    :default-value="readingComprehension.title"
                />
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
                    v-text="readingComprehension.content"
                ></textarea>
                <InputError :message="errors.content" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">{{ $t('Save') }}</Button>
            </div>
        </Form>

        <div
            class="max-w-xl space-y-4 rounded-lg border border-red-100 bg-red-50 p-4 dark:border-red-200/10 dark:bg-red-700/10"
        >
            <div class="relative space-y-0.5 text-red-600 dark:text-red-100">
                <p class="font-medium">{{ $t('Delete text') }}</p>
                <p class="text-sm">
                    {{ $t('This cannot be undone.') }}
                </p>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button variant="destructive">{{
                        $t('Delete text')
                    }}</Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="
                            ReadingComprehensionController.destroy.form(
                                readingComprehension,
                            )
                        "
                        v-slot="{ processing: deleting }"
                    >
                        <DialogHeader class="space-y-3">
                            <DialogTitle>
                                {{
                                    $t('Delete {name}?', {
                                        name: readingComprehension.title,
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
