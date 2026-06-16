<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { MessageSquare, Mail, Trash2, CheckCheck, Eye, ArrowRight } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps<{
    messages: any[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
    { title: 'Messages', href: '/Admin/Messages' },
];

const markAsRead = (id: number) => {
    router.patch(`/Admin/Messages/${id}/read`);
};

const destroy = (id: number) => {
    if (confirm('Supprimer ce message ?')) {
        router.delete(`/Admin/Messages/${id}`);
    }
};

const unreadCount = computed(() => props.messages.filter(m => !m.is_read).length);
</script>

<template>
    <Head>
        <title>Messagerie — Formaxo Admin</title>
        <meta name="description" content="Consultez et gérez les messages de vos visiteurs et clients Formaxo depuis un tableau de bord centralisé. Suivez vos leads et répondez aux demandes." />
        <meta property="og:title" content="Messagerie — Formaxo Admin" />
        <meta property="og:description" content="Consultez et gérez les messages de vos visiteurs et clients Formaxo." />
        <meta property="og:image" content="/logo.jpeg" />
        <meta name="twitter:title" content="Messagerie — Formaxo Admin" />
        <meta name="twitter:description" content="Consultez et gérez les messages de vos visiteurs et clients Formaxo." />
    </Head>

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="max-w-5xl mx-auto">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h1 class="text-3xl font-black uppercase tracking-tighter text-white">Messages</h1>
                    <p v-if="unreadCount > 0" class="text-slate-500 text-sm font-medium mt-2">
                        {{ unreadCount }} message{{ unreadCount > 1 ? 's' : '' }} non lu{{ unreadCount > 1 ? 's' : '' }}
                    </p>
                </div>
                <div class="flex items-center gap-3 text-slate-400 text-sm font-bold">
                    <Mail class="w-5 h-5" />
                    <span>{{ messages.length }} total</span>
                </div>
            </div>

            <div v-if="messages.length === 0" class="text-center py-32 border border-dashed border-slate-800 rounded-2xl">
                <MessageSquare class="w-16 h-16 text-slate-700 mx-auto mb-6" />
                <p class="text-slate-500 font-black uppercase tracking-widest">Aucun message pour le moment</p>
            </div>

            <div v-else class="space-y-4">
                <div v-for="msg in messages" :key="msg.id"
                    class="bg-[#0f172a] border border-slate-800 rounded-2xl p-6 transition-all duration-500 hover:border-indigo-500/30"
                    :class="{ 'border-l-4 border-l-indigo-500': !msg.is_read }">

                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-black text-white" :class="{ 'text-indigo-400': !msg.is_read }">{{ msg.name }}</h3>
                            <a :href="`mailto:${msg.email}`" class="text-sm text-slate-500 hover:text-indigo-400 transition-colors font-medium">{{ msg.email }}</a>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[9px] text-slate-600 font-bold uppercase">{{ new Date(msg.created_at).toLocaleDateString('fr-FR', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) }}</span>
                        </div>
                    </div>

                    <p class="text-slate-300 font-medium leading-relaxed mb-6 whitespace-pre-wrap">{{ msg.message }}</p>

                    <div class="flex items-center gap-3">
                        <button v-if="!msg.is_read" @click="markAsRead(msg.id)"
                            class="flex items-center gap-2 px-4 py-2 bg-indigo-600/10 text-indigo-400 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-indigo-600/20 transition-all">
                            <CheckCheck class="w-3.5 h-3.5" />
                            Marquer lu
                        </button>
                        <button @click="destroy(msg.id)"
                            class="flex items-center gap-2 px-4 py-2 bg-red-600/10 text-red-400 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600/20 transition-all">
                            <Trash2 class="w-3.5 h-3.5" />
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
