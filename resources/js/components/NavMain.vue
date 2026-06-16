<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { type NavItem } from '@/types';

defineProps<{
    items: NavItem[];
}>();

const { isCurrentUrl } = useCurrentUrl();
</script>

<template>
    <SidebarGroup class="px-4 py-4 bg-transparent">
        <SidebarGroupLabel class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-600 mb-4 px-2">
            Navigation Principale
        </SidebarGroupLabel>

        <SidebarMenu class="space-y-1">
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton as-child :is-active="isCurrentUrl(item.href)" :tooltip="item.title"
                    class="relative group/menu-button transition-all duration-300 rounded-xl h-11">
                    <Link :href="item.href" class="flex items-center gap-3 px-3 w-full  hover:bg-red-500" :class="[
                        isCurrentUrl(item.href)
                            ? 'text-white font-bold'
                            : 'text-slate-400 hover:text-slate-100 '
                    ]">
                        <div class="transition-transform duration-300 group-hover/menu-button:scale-110">
                            <component :is="item.icon" :class="[
                                'size-5 transition-colors duration-300',
                                isCurrentUrl(item.href) ? 'text-indigo-400' : 'text-slate-500 group-hover/menu-button:text-slate-300'
                            ]" />
                        </div>

                        <span class="text-sm tracking-tight">{{ item.title }}</span>

                        <div v-if="isCurrentUrl(item.href)"
                            class="absolute right-2 size-1.5 rounded-full bg-indigo-500 shadow-[0_0_10px_rgba(99,102,241,0.8)]">
                        </div>
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>

<style scoped>
/* Effet de glassmorphism sur l'item actif */
:deep([data-active="true"]) {
    background-color: rgba(255, 255, 255, 0.05) !important;
    border: 1px solid rgba(255, 255, 255, 0.08) !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Animation douce pour le changement d'onglet */
.sidebar-menu-button {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>