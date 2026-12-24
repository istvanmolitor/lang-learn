<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    BookOpen,
    FolderGit2,
    GraduationCap,
    IdCard,
    Languages,
    LayoutGrid,
    Layers,
    ScrollText,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as cardsIndex } from '@/routes/cards';
import { index as decksIndex } from '@/routes/decks';
import { index as languagesIndex } from '@/routes/languages';
import { index as lessonsIndex } from '@/routes/lessons';
import { index as readingComprehensionsIndex } from '@/routes/reading-comprehensions';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Cards',
        href: cardsIndex(),
        icon: IdCard,
    },
    {
        title: 'Decks',
        href: decksIndex(),
        icon: Layers,
    },
    {
        title: 'Lessons',
        href: lessonsIndex(),
        icon: GraduationCap,
    },
    {
        title: 'Reading comprehension',
        href: readingComprehensionsIndex(),
        icon: ScrollText,
    },
    {
        title: 'Languages',
        href: languagesIndex(),
        icon: Languages,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Repository',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: FolderGit2,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
