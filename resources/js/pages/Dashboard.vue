<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import {
    BookOpen, Users, Eye, Calendar,
    TrendingUp, DollarSign, CreditCard,
    ArrowRight, ShieldCheck, Zap
} from 'lucide-vue-next';

const props = defineProps<{
    totalFormations: number;
    totalClients: number;
    totalVisitors: number;
    loginChart: { date: string; count: number }[];
    manualPayments: {
        paid_at: string;
        full_name: string;
        email: string;
        formation_title: string;
        price: number;
    }[];
}>();

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: dashboard().url },
];

const maxLoginCount = Math.max(...props.loginChart.map(d => d.count), 1);

const formatDate = (dateStr: string) => {
    const d = new Date(dateStr + 'T00:00:00');
    return d.toLocaleDateString('fr-FR', { day: '2-digit', month: 'short' });
};
</script>

<template>
    <Head>
        <title>Dashboard — Formaxo Admin</title>
        <meta name="description" content="Tableau de bord d'administration Formaxo — Gérez vos formations, clients, statistiques et paiements en temps réel. Interface puissante pour piloter votre plateforme e-learning." />
        <meta property="og:title" content="Dashboard — Formaxo Admin" />
        <meta property="og:description" content="Tableau de bord d'administration Formaxo — pilotez votre plateforme e-learning." />
        <meta property="og:image" content="/logo.jpeg" />
        <meta name="twitter:title" content="Dashboard — Formaxo Admin" />
        <meta name="twitter:description" content="Tableau de bord d'administration Formaxo." />
    </Head>

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="max-w-7xl mx-auto">

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-[#0f172a] border border-slate-800 rounded-2xl p-8 group hover:border-indigo-500/50 transition-all duration-500">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-14 h-14 bg-indigo-600/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <BookOpen class="w-6 h-6 text-indigo-400" />
                        </div>
                        <span class="text-4xl font-black text-white">{{ totalFormations }}</span>
                    </div>
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400">Formations</h3>
                </div>

                <div class="bg-[#0f172a] border border-slate-800 rounded-2xl p-8 group hover:border-purple-500/50 transition-all duration-500">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-14 h-14 bg-purple-600/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <Users class="w-6 h-6 text-purple-400" />
                        </div>
                        <span class="text-4xl font-black text-white">{{ totalClients }}</span>
                    </div>
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400">Clients</h3>
                </div>

                <div class="bg-[#0f172a] border border-slate-800 rounded-2xl p-8 group hover:border-cyan-500/50 transition-all duration-500">
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-14 h-14 bg-cyan-600/10 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform">
                            <Eye class="w-6 h-6 text-cyan-400" />
                        </div>
                        <span class="text-4xl font-black text-white">{{ totalVisitors }}</span>
                    </div>
                    <h3 class="text-sm font-black uppercase tracking-widest text-slate-400">Visiteurs</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 mb-12">

                <!-- Login Chart -->
                <div class="lg:col-span-3 bg-[#0f172a] border border-slate-800 rounded-2xl p-8">
                    <div class="flex items-center gap-3 mb-8">
                        <TrendingUp class="w-5 h-5 text-indigo-400" />
                        <h2 class="text-lg font-black uppercase tracking-widest text-white">Connexions journalières</h2>
                    </div>
                    <div class="flex items-end gap-1.5 h-48">
                        <div v-for="day in loginChart" :key="day.date"
                            class="flex-1 flex flex-col items-center justify-end group/chart">
                            <div class="relative w-full">
                                <div class="w-full rounded-t-sm transition-all duration-500 group-hover/chart:opacity-80"
                                    :style="{
                                        height: Math.max((day.count / maxLoginCount) * 180, day.count > 0 ? 4 : 0) + 'px',
                                        background: day.count > 0
                                            ? 'linear-gradient(180deg, #6366f1 0%, #4f46e5 100%)'
                                            : 'transparent'
                                    }">
                                </div>
                                <div v-if="day.count > 0"
                                    class="absolute -top-6 left-1/2 -translate-x-1/2 bg-slate-800 text-[9px] font-black text-white px-2 py-1 rounded opacity-0 group-hover/chart:opacity-100 transition-opacity whitespace-nowrap">
                                    {{ day.count }} connexion{{ day.count > 1 ? 's' : '' }}
                                </div>
                            </div>
                            <span class="text-[7px] font-bold text-slate-600 mt-2 uppercase rotate-45 origin-left"
                                :class="{ '!text-indigo-400': day.count > 0 }">
                                {{ formatDate(day.date) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Manual Payments -->
                <div class="lg:col-span-2 bg-[#0f172a] border border-slate-800 rounded-2xl p-8">
                    <div class="flex items-center gap-3 mb-8">
                        <CreditCard class="w-5 h-5 text-emerald-400" />
                        <h2 class="text-lg font-black uppercase tracking-widest text-white">Paiements manuels</h2>
                    </div>

                    <div v-if="manualPayments.length === 0" class="text-center py-12">
                        <DollarSign class="w-10 h-10 text-slate-700 mx-auto mb-4" />
                        <p class="text-slate-500 text-sm font-bold uppercase tracking-widest">Aucun paiement manuel</p>
                    </div>

                    <div v-else class="space-y-4 max-h-96 overflow-y-auto scrollbar-hide">
                        <div v-for="pm in manualPayments" :key="pm.paid_at + pm.email + pm.formation_title"
                            class="bg-slate-800/30 rounded-xl p-4 border border-slate-700/50 hover:border-emerald-500/30 transition-all">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-sm font-black text-white">{{ pm.full_name }}</span>
                                <span class="text-xs font-black text-emerald-400">{{ pm.price }}€</span>
                            </div>
                            <p class="text-xs text-slate-400 font-medium mb-2">{{ pm.formation_title }}</p>
                            <div class="flex justify-between items-center">
                                <span class="text-[9px] text-slate-600 font-bold uppercase tracking-wider">{{ pm.email }}</span>
                                <span class="text-[9px] text-slate-600 font-bold">{{ new Date(pm.paid_at).toLocaleDateString('fr-FR') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </AppLayout>
</template>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
