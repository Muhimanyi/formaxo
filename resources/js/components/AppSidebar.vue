<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    BookOpen, Globe, LayoutGrid, Users, Mail,
    MessageSquare, Zap
} from 'lucide-vue-next';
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
import { type NavItem } from '@/types';

const page = usePage();

const mainNavItems: NavItem[] = [
    {
        title: 'Tableau de bord',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Formations',
        href: '/Admin/Formations',
        icon: BookOpen,
    },
    {
        title: 'Catégories',
        href: '/Admin/Categories',
        icon: LayoutGrid,
    },
    {
        title: 'Plans & Tarifs',
        href: '/Admin/Plans',
        icon: Zap,
    },
    {
        title: 'Gestion Clients',
        href: '/Admin/Clients',
        icon: Users,
    },
    {
        title: 'Messages',
        href: '/Admin/Messages',
        icon: Mail,
    }
];

const footerNavItems: NavItem[] = [
    {
        title: 'Voir le Site Public',
        href: '/',
        icon: Globe,
    },
    {
        title: 'Support Telegram',
        href: 'https://t.me/nathascott',
        icon: MessageSquare,
    }
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset" class="border-r border-white/5 bg-[#020617]">

        <SidebarHeader class="py-6 px-4">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child class="hover:bg-transparent transition-none">
                        <Link :href="dashboard()" class="flex items-center gap-3">
                            <div class="flex aspect-square size-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-700 text-white shadow-lg shadow-indigo-500/20 font-black italic">
                                FD
                            </div>
                            <div class="grid flex-1 text-left text-sm leading-tight group-data-[collapsible=icon]:hidden">
                                <span class="truncate font-black uppercase tracking-wider text-slate-100">Formaxo</span>
                                <span class="truncate text-[10px] text-indigo-400 font-bold uppercase tracking-[0.2em]">Admin Suite</span>
                            </div>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent class="px-2 scrollbar-none">
            <NavMain :items="mainNavItems" />

            <div class="mt-8 px-4 py-4 rounded-xl bg-white/[0.03] border border-white/5 mx-2 group-data-[collapsible=icon]:hidden">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 mb-3 text-center">Système</p>
                <div class="flex items-center justify-center gap-2">
                    <div class="size-2 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)] animate-pulse"></div>
                    <span class="text-[10px] font-bold text-slate-300 uppercase tracking-widest">Serveur Live</span>
                </div>
            </div>
        </SidebarContent>

        <SidebarFooter class="p-4 space-y-4">
            <div class="border-t border-white/5 pt-4">
                <NavFooter :items="footerNavItems" />
            </div>
            <div class="bg-slate-900/40 rounded-2xl p-1 border border-white/5">
                <NavUser />
            </div>
        </SidebarFooter>
    </Sidebar>
</template>

<style scoped>
/* Supprime les scrollbars tout en permettant le scroll si nécessaire */
.scrollbar-none::-webkit-scrollbar {
    display: none;
}
.scrollbar-none {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>    