<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import LessonController from '@/actions/App/Http/Controllers/LessonController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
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
import { index } from '@/routes/lessons';
import type { BreadcrumbItem, Language, Lesson, Level } from '@/types';

const props = defineProps<{
    lesson: Lesson;
    languages: Language[];
    lessons: Lesson[];
    levels: Level[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Lessons', href: index() },
            { title: 'Edit lesson', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});

const lessonPrerequisiteIds =
    props.lesson.prerequisites?.map((prerequisite) => prerequisite.id) ?? [];
</script>

<template>
    <Head :title="$t('Edit lesson')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Edit lesson')"
            :description="
                $t('Update the {name} lesson', { name: lesson.title })
            "
        />

        <Form
            v-bind="LessonController.update.form(lesson)"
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
                        :selected="language.id === lesson.language_id"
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
                    :default-value="lesson.title"
                />
                <InputError :message="errors.title" />
            </div>

            <div class="grid gap-2">
                <Label for="slug">{{ $t('Slug') }}</Label>
                <Input
                    id="slug"
                    name="slug"
                    required
                    :default-value="lesson.slug"
                />
                <InputError :message="errors.slug" />
            </div>

            <div class="grid gap-2">
                <Label for="level_id">{{ $t('Level') }}</Label>
                <select
                    id="level_id"
                    name="level_id"
                    required
                    class="h-9 w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-xs outline-none md:text-sm dark:bg-input/30"
                >
                    <option value="">—</option>
                    <option
                        v-for="level in levels"
                        :key="level.id"
                        :value="level.id"
                        :selected="level.id === lesson.level_id"
                    >
                        {{ level.code }} – {{ level.name }}
                    </option>
                </select>
                <InputError :message="errors.level_id" />
            </div>

            <div class="grid gap-2">
                <Label for="position">{{ $t('Position') }}</Label>
                <Input
                    id="position"
                    name="position"
                    type="number"
                    min="0"
                    :default-value="lesson.position"
                />
                <InputError :message="errors.position" />
            </div>

            <div class="grid gap-2">
                <Label for="content">{{ $t('Content') }}</Label>
                <textarea
                    id="content"
                    name="content"
                    rows="12"
                    required
                    class="w-full min-w-0 rounded-md border border-input bg-transparent px-3 py-2 font-mono text-sm shadow-xs outline-none dark:bg-input/30"
                    v-text="lesson.content"
                ></textarea>
                <InputError :message="errors.content" />
            </div>

            <div class="grid gap-2">
                <Label>{{ $t('Prerequisites') }}</Label>
                <div class="space-y-2">
                    <div
                        v-for="prerequisite in lessons"
                        :key="prerequisite.id"
                        class="flex items-center gap-2"
                    >
                        <Checkbox
                            :id="`prerequisite-${prerequisite.id}`"
                            name="prerequisite_ids[]"
                            :value="prerequisite.id"
                            :default-value="
                                lessonPrerequisiteIds.includes(prerequisite.id)
                            "
                        />
                        <Label :for="`prerequisite-${prerequisite.id}`">{{
                            prerequisite.title
                        }}</Label>
                    </div>
                    <p
                        v-if="lessons.length === 0"
                        class="text-sm text-muted-foreground"
                    >
                        {{ $t('No other lessons yet.') }}
                    </p>
                </div>
                <InputError :message="errors.prerequisite_ids" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">{{ $t('Save') }}</Button>
            </div>
        </Form>

        <div
            class="max-w-xl space-y-4 rounded-lg border border-red-100 bg-red-50 p-4 dark:border-red-200/10 dark:bg-red-700/10"
        >
            <div class="relative space-y-0.5 text-red-600 dark:text-red-100">
                <p class="font-medium">{{ $t('Delete lesson') }}</p>
                <p class="text-sm">
                    {{
                        $t(
                            'Lessons that require this one as a prerequisite will have it removed.',
                        )
                    }}
                </p>
            </div>

            <Dialog>
                <DialogTrigger as-child>
                    <Button variant="destructive">{{
                        $t('Delete lesson')
                    }}</Button>
                </DialogTrigger>
                <DialogContent>
                    <Form
                        v-bind="LessonController.destroy.form(lesson)"
                        v-slot="{ processing: deleting }"
                    >
                        <DialogHeader class="space-y-3">
                            <DialogTitle>
                                {{
                                    $t('Delete {name}?', { name: lesson.title })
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
