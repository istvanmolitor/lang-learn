<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import ReadingComprehensionController from '@/actions/App/Http/Controllers/ReadingComprehensionController';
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
import { useAuth } from '@/composables/useAuth';
import { create, index, show } from '@/routes/reading-comprehensions';
import type { BreadcrumbItem, ReadingComprehension } from '@/types';

defineProps<{
    readingComprehensions: ReadingComprehension[];
}>();

const { isAdmin } = useAuth();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Reading comprehension', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Reading comprehension')" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-center justify-between">
            <Heading
                :title="$t('Reading comprehension')"
                :description="$t('Manage reading comprehension texts')"
            />
            <Button v-if="isAdmin" as-child>
                <Link :href="create()">{{ $t('Add text') }}</Link>
            </Button>
        </div>

        <div class="overflow-hidden rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left">
                    <tr>
                        <th class="px-4 py-2 font-medium">{{ $t('Title') }}</th>
                        <th class="px-4 py-2 font-medium">
                            {{ $t('Language') }}
                        </th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr
                        v-for="readingComprehension in readingComprehensions"
                        :key="readingComprehension.id"
                    >
                        <td class="px-4 py-2">
                            <Link
                                :href="show(readingComprehension)"
                                class="hover:underline"
                            >
                                {{ readingComprehension.title }}
                            </Link>
                        </td>
                        <td class="px-4 py-2">
                            {{ readingComprehension.language?.native_name }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            <div v-if="isAdmin" class="flex justify-end gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <Link
                                        :href="
                                            ReadingComprehensionController.edit.url(
                                                readingComprehension,
                                            )
                                        "
                                    >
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
                                                ReadingComprehensionController.destroy.form(
                                                    readingComprehension,
                                                )
                                            "
                                            v-slot="{ processing }"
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
                    <tr v-if="readingComprehensions.length === 0">
                        <td
                            colspan="3"
                            class="px-4 py-6 text-center text-muted-foreground"
                        >
                            {{ $t('No reading comprehension texts yet.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
