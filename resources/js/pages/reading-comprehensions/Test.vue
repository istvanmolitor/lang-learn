<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import QuestionsTest from '@/components/QuestionsTest.vue';
import { Button } from '@/components/ui/button';
import { index, show } from '@/routes/reading-comprehensions';
import type { BreadcrumbItem, TestQuestion } from '@/types';

defineProps<{
    readingComprehension: {
        id: number;
        knowledge_item_id: number;
        title: string;
    };
    questions: TestQuestion[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Reading comprehension', href: index() },
            { title: 'Text', href: index() },
            { title: 'Test', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('{title} test', { title: readingComprehension.title })" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading
                :title="
                    $t('{title} test', { title: readingComprehension.title })
                "
            />
            <Button variant="outline" size="sm" as-child>
                <Link :href="show(readingComprehension)">{{
                    $t('Back to text')
                }}</Link>
            </Button>
        </div>

        <div class="max-w-3xl">
            <QuestionsTest
                :knowledge-item-id="readingComprehension.knowledge_item_id"
                :questions="questions"
            />
        </div>
    </div>
</template>
