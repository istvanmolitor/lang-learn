<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import LessonController from '@/actions/App/Http/Controllers/LessonController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { create, index } from '@/routes/lessons';
import type { BreadcrumbItem, Language, Lesson, Level } from '@/types';

defineProps<{
    languages: Language[];
    lessons: Lesson[];
    levels: Level[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Lessons', href: index() },
            { title: 'Add lesson', href: create() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Add lesson')" />

    <div class="flex flex-col space-y-6 p-4">
        <Heading
            :title="$t('Add lesson')"
            :description="$t('Add a new lesson to the curriculum')"
        />

        <Form
            v-bind="LessonController.store.form()"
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
                <Label for="slug">{{ $t('Slug') }}</Label>
                <Input id="slug" name="slug" required placeholder="to-be" />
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
                    default-value="0"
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
                ></textarea>
                <InputError :message="errors.content" />
            </div>

            <div class="grid gap-2">
                <Label>{{ $t('Prerequisites') }}</Label>
                <div class="space-y-2">
                    <div
                        v-for="lesson in lessons"
                        :key="lesson.id"
                        class="flex items-center gap-2"
                    >
                        <Checkbox
                            :id="`prerequisite-${lesson.id}`"
                            name="prerequisite_ids[]"
                            :value="lesson.id"
                        />
                        <Label :for="`prerequisite-${lesson.id}`">{{
                            lesson.title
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
    </div>
</template>
