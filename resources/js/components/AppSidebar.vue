<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { FileText, Users, Calendar, Plus, FileText as History } from 'lucide-vue-next';
import AppLogo from '@/components/AppLogo.vue';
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
import users from '@/routes/users';
import type { NavItem } from '@/types';
import { computed } from 'vue';

const page = usePage();

// Check if current page is a user page
const isUserPage = computed(() => {
    const url = page.url || '';
    return url.includes('/user/');
});

// Admin navigation items
const adminNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: FileText,
    },
    {
        title: 'Kelola User',
        href: users.index(),
        icon: Users,
    },
];

// User navigation items
const userNavItems: NavItem[] = [
    {
        title: 'Sisa Kuota',
        href: '/user/quota',
        icon: Calendar,
    },
    {
        title: 'Ajukan Cuti',
        href: '/user/request',
        icon: Plus,
    },
    {
        title: 'Riwayat Cuti',
        href: '/user/history',
        icon: History,
    },
];

const mainNavItems = computed(() => {
    return isUserPage.value ? userNavItems : adminNavItems;
});

const sidebarLabel = computed(() => {
    return isUserPage.value ? 'USER MENU' : 'ADMIN MENU';
});

const logoHref = computed(() => {
    return isUserPage.value ? '/user/quota' : '/dashboard';
});
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="logoHref">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" :label="sidebarLabel" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
