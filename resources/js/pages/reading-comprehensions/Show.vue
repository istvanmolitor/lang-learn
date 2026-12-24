<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import ReadingComprehensionController from '@/actions/App/Http/Controllers/ReadingComprehensionController';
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
import { index } from '@/routes/reading-comprehensions';
import type { BreadcrumbItem, ReadingComprehension } from '@/types';

const props = defineProps<{
    readingComprehension: ReadingComprehension;
}>();

const { isAdmin } = useAuth();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Reading comprehension', href: index() },
            { title: 'Text', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="readingComprehension.title" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-start justify-between gap-4">
            <Heading :title="readingComprehension.title" />
            <div v-if="isAdmin" class="flex shrink-0 gap-2">
                <Button variant="outline" size="sm" as-child>
                    <Link
                        :href="
                            ReadingComprehensionController.edit.url(
                                readingComprehension,
                            )
                        "
                        >{{ $t('Edit') }}</Link
                    >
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
            <Badge v-if="readingComprehension.language" variant="outline">
                {{ readingComprehension.language.native_name }}
            </Badge>
        </div>

        <div class="max-w-3xl space-y-2">
            <h3 class="text-sm font-medium text-muted-foreground">
                {{ $t('Text') }}
            </h3>
            <div class="rounded-lg border bg-card p-4">
                <MarkdownContent :content="readingComprehension.content" />
            </div>
        </div>

        <div
            v-if="
                (readingComprehension.knowledge_item?.questions?.length ?? 0) >
                0
            "
            class="max-w-3xl space-y-2"
        >
            <h3 class="text-sm font-medium text-muted-foreground">
                {{ $t('Comprehension questions') }}
            </h3>
            <Button variant="outline" size="sm" as-child>
                <Link
                    :href="
                        ReadingComprehensionController.test.url(
                            readingComprehension,
                        )
                    "
                    >{{ $t('Take the test') }}</Link
                >
            </Button>
        </div>

        <div v-if="isAdmin" class="max-w-3xl space-y-2">
            <h3 class="text-sm font-medium text-muted-foreground">
                {{ $t('Manage questions') }}
            </h3>
            <QuestionsSection
                :knowledge-item-id="readingComprehension.knowledge_item_id"
                :questions="
                    readingComprehension.knowledge_item?.questions ?? []
                "
            />
        </div>
    </div>
</template>
