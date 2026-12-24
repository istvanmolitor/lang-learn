<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import QuestionsTest from '@/components/QuestionsTest.vue';
import { Button } from '@/components/ui/button';
import { index, show } from '@/routes/lessons';
import type { BreadcrumbItem, TestQuestion } from '@/types';

defineProps<{
    lesson: {
        id: number;
        knowledge_item_id: number;
        title: string;
        slug: string;
    };
    questions: TestQuestion[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Lessons', href: index() },
            { title: 'Lesson', href: index() },
            { title: 'Test', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('{title} test', { title: lesson.title })" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading
                :title="$t('{title} test', { title: lesson.title })"
                :description="lesson.slug"
            />
            <Button variant="outline" size="sm" as-child>
                <Link :href="show(lesson)">{{ $t('Back to lesson') }}</Link>
            </Button>
        </div>

        <div class="max-w-3xl">
            <QuestionsTest
                :knowledge-item-id="lesson.knowledge_item_id"
                :questions="questions"
            />
        </div>
    </div>
</template>
