<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import { SidebarTrigger } from '@/components/ui/sidebar';
import type { BreadcrumbItem } from '@/types';
import { Bell, Search, Clock } from 'lucide-vue-next'; // On ajoute quelques icônes pro

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

// Petite fonction pour l'heure en temps réel (optionnel mais stylé)
const currentTime = new Date().toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
</script>

<template>
    <header
        class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between gap-2 border-b border-white/5 bg-[#020617]/80 backdrop-blur-md px-6 transition-all ease-in-out md:px-8"
    >
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
                <SidebarTrigger class="-ml-1 text-slate-400 hover:text-indigo-400 hover:bg-white/5 transition-colors" />
                <div class="h-4 w-[1px] bg-white/10 mx-2 hidden md:block"></div> <template v-if="breadcrumbs && breadcrumbs.length > 0">
                    <Breadcrumbs :breadcrumbs="breadcrumbs" class="text-sm font-medium" />
                </template>
            </div>
        </div>

        <div class="flex items-center gap-6">
            
            <button class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/5 border border-white/10 text-slate-400 hover:text-white hover:border-white/20 transition-all">
                <Search class="size-4" />
                <span class="text-xs font-medium">Rechercher...</span>
                <kbd class="ml-2 pointer-events-none inline-flex h-5 select-none items-center gap-1 rounded border border-white/10 bg-white/5 px-1.5 font-mono text-[10px] font-medium opacity-100">
                    <span class="text-xs">⌘</span>K
                </kbd>
            </button>

            <div class="hidden sm:flex items-center gap-4 border-l border-white/10 pl-6">
                <div class="flex flex-col items-end">
                    <span class="text-[10px] font-black uppercase tracking-widest text-indigo-400">Session Admin</span>
                    <div class="flex items-center gap-2">ko
                        <Clock class="size-3 text-slate-500" />
                        <span class="text-xs font-bold text-slate-200">{{ currentTime }}</span>
                    </div>
                </div>
                
                <button class="relative p-2 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all group">
                    <Bell class="size-5 text-slate-400 group-hover:text-indigo-400" />
                    <span class="absolute top-2 right-2.5 size-2 rounded-full bg-indigo-500 border-2 border-[#020617]"></span>
                </button>
            </div>
        </div>
    </header>
</template>

<style scoped>
/* Effet de lueur sous le header */
header {
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
}


</style>