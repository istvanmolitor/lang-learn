<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import LessonController from '@/actions/App/Http/Controllers/LessonController';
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
import { create, index, show } from '@/routes/lessons';
import type { BreadcrumbItem, Lesson } from '@/types';

defineProps<{
    lessons: Lesson[];
}>();

const { isAdmin } = useAuth();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Lessons', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Lessons')" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-center justify-between">
            <Heading
                :title="$t('Lessons')"
                :description="$t('Manage the lesson curriculum')"
            />
            <Button v-if="isAdmin" as-child>
                <Link :href="create()">{{ $t('Add lesson') }}</Link>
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
                        <th class="px-4 py-2 font-medium">{{ $t('Level') }}</th>
                        <th class="px-4 py-2 font-medium">
                            {{ $t('Prerequisites') }}
                        </th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="lesson in lessons" :key="lesson.id">
                        <td class="px-4 py-2">
                            <Link :href="show(lesson)" class="hover:underline">
                                {{ lesson.title }}
                            </Link>
                            <div
                                class="font-mono text-xs text-muted-foreground"
                            >
                                {{ lesson.slug }}
                            </div>
                        </td>
                        <td class="px-4 py-2">
                            {{ lesson.language?.native_name }}
                        </td>
                        <td class="px-4 py-2">{{ lesson.level?.code }}</td>
                        <td class="px-4 py-2">
                            {{ lesson.prerequisites_count ?? 0 }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            <div v-if="isAdmin" class="flex justify-end gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <Link
                                        :href="
                                            LessonController.edit.url(lesson)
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
                                                LessonController.destroy.form(
                                                    lesson,
                                                )
                                            "
                                            v-slot="{ processing }"
                                        >
                                            <DialogHeader class="space-y-3">
                                                <DialogTitle>
                                                    {{
                                                        $t('Delete {name}?', {
                                                            name: lesson.title,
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
                    <tr v-if="lessons.length === 0">
                        <td
                            colspan="5"
                            class="px-4 py-6 text-center text-muted-foreground"
                        >
                            {{ $t('No lessons yet.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
