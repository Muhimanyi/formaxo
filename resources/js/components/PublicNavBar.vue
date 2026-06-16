<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import FlashNotification from '@/components/FlashNotification.vue';
import {
    Menu,
    X,
    ChevronRight,
    ShoppingCart
} from 'lucide-vue-next';

const isMenuOpen = ref(false);

const navLinks = [
    { name: 'Accueil', href: '/' },
    { name: 'Nos formations', href: '/formations' },
    { name: 'VIP', href: '/vip' },
    { name: 'Contact', href: '/contact' },
];
</script>

<template>
    <FlashNotification />
    <nav class="fixed top-0 w-full z-[100] bg-[#020617]/95 backdrop-blur-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">

            <Link href="/" class="flex items-center gap-3 group">
                <img src="/logo.jpeg" class="h-12 rounded" alt="Formaxo">
            </Link>

            <div class="hidden md:flex items-center gap-10">
                <Link v-for="link in navLinks" :key="link.name" :href="link.href"
                    class="text-slate-400 hover:text-white text-sm font-bold uppercase tracking-widest transition-colors">
                    {{ link.name }}
                </Link>
            </div>

            <button @click="isMenuOpen = !isMenuOpen" class="md:hidden text-white p-2 hover:bg-slate-800 rounded-lg transition-colors">
                <Menu v-if="!isMenuOpen" class="w-7 h-7" />
                <X v-else class="w-7 h-7" />
            </button>
        </div>

        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0 -translate-y-4"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-4"
        >
            <div v-if="isMenuOpen" class="md:hidden absolute top-20 left-0 w-full bg-[#020617] border-b border-slate-800 shadow-2xl">
                <div class="flex flex-col p-6 gap-6">
                    <Link v-for="link in navLinks" :key="link.name" :href="link.href" @click="isMenuOpen = false"
                        class="flex justify-between items-center text-slate-300 font-bold text-lg uppercase tracking-widest">
                        {{ link.name }}
                        <ChevronRight class="w-5 h-5 text-indigo-500" />
                    </Link>
                    <Link href="/vip" @click="isMenuOpen = false"
                        class="flex justify-between items-center text-yellow-500 font-bold text-lg uppercase tracking-widest">
                        Offre VIP
                        <ChevronRight class="w-5 h-5 text-yellow-500" />
                    </Link>

                    <hr class="border-slate-800" />
                </div>
            </div>
        </Transition>
    </nav>

    <div class="h-20"></div>

    <a href="https://t.me/nathascott" target="_blank" rel="noopener noreferrer"
       class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 bg-[#0088cc] hover:bg-[#0077b5] text-white rounded-full shadow-lg shadow-black/30 hover:shadow-xl hover:shadow-black/40 transition-all duration-300 hover:scale-110 active:scale-95">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>
    </a>
</template>