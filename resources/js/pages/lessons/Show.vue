<script setup lang="ts">
import { Form, Head, Link, useHttp } from '@inertiajs/vue3';
import { ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { toast } from 'vue-sonner';
import LessonController from '@/actions/App/Http/Controllers/LessonController';
import LessonReviewController from '@/actions/App/Http/Controllers/LessonReviewController';
import DifficultyRating from '@/components/DifficultyRating.vue';
import Heading from '@/components/Heading.vue';
import MarkdownContent from '@/components/MarkdownContent.vue';
import QuestionsSection from '@/components/QuestionsSection.vue';
import { Badge } from '@/components/ui/badge';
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
import { index, show } from '@/routes/lessons';
import type { BreadcrumbItem, Difficulty, Lesson } from '@/types';

const props = defineProps<{
    lesson: Lesson;
}>();

const { t } = useI18n();
const { isAdmin } = useAuth();

const submitting = ref(false);

const review = useHttp<{ difficulty: Difficulty | null }>({
    difficulty: null,
});

function rate(difficulty: Difficulty): void {
    if (submitting.value) {
        return;
    }

    submitting.value = true;
    review.difficulty = difficulty;

    review.post(LessonReviewController.store.url(props.lesson), {
        onSuccess: () => {
            toast.success(t('Difficulty logged.'));
        },
        onError: () => {
            toast.error(t('Could not log the difficulty.'));
        },
        onFinish: () => {
            submitting.value = false;
        },
    });
}

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Lessons', href: index() },
            { title: 'Lesson', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="lesson.title" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading :title="lesson.title" :description="lesson.slug" />
            <div v-if="isAdmin" class="flex shrink-0 gap-2">
                <Button variant="outline" size="sm" as-child>
                    <Link :href="LessonController.edit.url(lesson)">{{
                        $t('Edit')
                    }}</Link>
                </Button>

                <Dialog>
                    <DialogTrigger as-child>
                        <Button variant="destructive" size="sm">
                            {{ $t('Delete') }}
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <Form
                            v-bind="LessonController.destroy.form(lesson)"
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
                                    {{ $t('This cannot be undone.') }}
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
        </div>

        <div class="flex flex-wrap gap-2">
            <Badge v-if="lesson.level" variant="secondary">{{
                lesson.level.code
            }}</Badge>
            <Badge v-if="lesson.language" variant="outline">{{
                lesson.language.native_name
            }}</Badge>
        </div>

        <div class="max-w-3xl space-y-2">
            <h3 class="text-sm font-medium text-muted-foreground">
                {{ $t('Content') }}
            </h3>
            <div class="rounded-lg border bg-card p-4">
                <MarkdownContent :content="lesson.content" />
            </div>
        </div>

        <div class="max-w-3xl space-y-2">
            <h3 class="text-sm font-medium text-muted-foreground">
                {{ $t('How difficult was this lesson?') }}
            </h3>
            <DifficultyRating :disabled="submitting" @rate="rate" />
        </div>

        <div
            v-if="(lesson.knowledge_item?.questions?.length ?? 0) > 0"
            class="max-w-3xl space-y-2"
        >
            <h3 class="text-sm font-medium text-muted-foreground">
                {{ $t('Check questions') }}
            </h3>
            <Button variant="outline" size="sm" as-child>
                <Link :href="LessonController.test.url(lesson)">{{
                    $t('Take the test')
                }}</Link>
            </Button>
        </div>

        <div v-if="isAdmin" class="max-w-3xl space-y-2">
            <h3 class="text-sm font-medium text-muted-foreground">
                {{ $t('Manage questions') }}
            </h3>
            <QuestionsSection
                :knowledge-item-id="lesson.knowledge_item_id"
                :questions="lesson.knowledge_item?.questions ?? []"
            />
        </div>

        <div class="grid max-w-3xl gap-6 sm:grid-cols-2">
            <div class="space-y-2">
                <h3 class="text-sm font-medium text-muted-foreground">
                    {{ $t('Prerequisites') }}
                </h3>
                <ul
                    v-if="
                        lesson.prerequisites && lesson.prerequisites.length > 0
                    "
                    class="space-y-1"
                >
                    <li
                        v-for="prerequisite in lesson.prerequisites"
                        :key="prerequisite.id"
                    >
                        <Link
                            :href="show(prerequisite)"
                            class="text-sm text-foreground underline-offset-4 hover:underline"
                        >
                            {{ prerequisite.title }}
                        </Link>
                    </li>
                </ul>
                <p v-else class="text-sm text-muted-foreground">
                    {{ $t('None.') }}
                </p>
            </div>

            <div class="space-y-2">
                <h3 class="text-sm font-medium text-muted-foreground">
                    {{ $t('Unlocks') }}
                </h3>
                <ul
                    v-if="lesson.dependents && lesson.dependents.length > 0"
                    class="space-y-1"
                >
                    <li
                        v-for="dependent in lesson.dependents"
                        :key="dependent.id"
                    >
                        <Link
                            :href="show(dependent)"
                            class="text-sm text-foreground underline-offset-4 hover:underline"
                        >
                            {{ dependent.title }}
                        </Link>
                    </li>
                </ul>
                <p v-else class="text-sm text-muted-foreground">
                    {{ $t('None.') }}
                </p>
            </div>
        </div>
    </div>
</template>
