<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import PublicNavBar from '@/components/PublicNavBar.vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="min-h-screen bg-[#020617] selection:bg-indigo-500/40">
        <PublicNavBar />

        <div class="min-h-screen flex flex-col items-center justify-center px-6 pt-24 pb-20">
            <div class="w-full max-w-md">
                <div class="flex flex-col gap-8">
                    <div class="flex flex-col items-center gap-4">
                        <Link
                            :href="home()"
                            class="flex flex-col items-center gap-2 font-medium"
                        >
                            <div
                                class="mb-1 flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-600 shadow-lg shadow-indigo-500/20"
                            >
                                <AppLogoIcon
                                    class="size-8 fill-current text-white"
                                />
                            </div>
                        </Link>
                        <div class="space-y-2 text-center">
                            <h1 class="text-2xl font-black text-white uppercase tracking-tight">
                                {{ title }}
                            </h1>
                            <p class="text-sm text-slate-400 font-medium">
                                {{ description }}
                            </p>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-800 bg-[#0f172a] p-8 shadow-xl shadow-black/20">
                        <slot />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
