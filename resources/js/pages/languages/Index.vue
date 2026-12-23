<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import LanguageController from '@/actions/App/Http/Controllers/LanguageController';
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
import { create, index } from '@/routes/languages';
import type { BreadcrumbItem, Language } from '@/types';

defineProps<{
    languages: Language[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Languages', href: index() },
        ] satisfies BreadcrumbItem[],
    },
});
</script>

<template>
    <Head :title="$t('Languages')" />

    <div class="flex flex-col space-y-6 p-4">
        <div class="flex items-center justify-between">
            <Heading
                :title="$t('Languages')"
                :description="$t('Manage the languages available in the app')"
            />
            <Button as-child>
                <Link :href="create()">{{ $t('Add language') }}</Link>
            </Button>
        </div>

        <div class="overflow-hidden rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left">
                    <tr>
                        <th class="px-4 py-2 font-medium">{{ $t('Code') }}</th>
                        <th class="px-4 py-2 font-medium">{{ $t('Name') }}</th>
                        <th class="px-4 py-2 font-medium">
                            {{ $t('Native name') }}
                        </th>
                        <th class="px-4 py-2"></th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr v-for="language in languages" :key="language.id">
                        <td class="px-4 py-2 font-mono">
                            {{ language.code }}
                        </td>
                        <td class="px-4 py-2">{{ language.name }}</td>
                        <td class="px-4 py-2">
                            {{ language.native_name }}
                        </td>
                        <td class="px-4 py-2 text-right">
                            <div class="flex justify-end gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <Link
                                        :href="
                                            LanguageController.edit.url(
                                                language,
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
                                                LanguageController.destroy.form(
                                                    language,
                                                )
                                            "
                                            v-slot="{ processing }"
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
                    <tr v-if="languages.length === 0">
                        <td
                            colspan="4"
                            class="px-4 py-6 text-center text-muted-foreground"
                        >
                            {{ $t('No languages yet.') }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
