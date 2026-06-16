<script setup lang="ts">
import { ref, watch } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Plus, Trash2, Edit3, X, CheckCircle2, Infinity as InfinityIcon, GripVertical } from 'lucide-vue-next';

const props = defineProps<{ plans: any[] }>();

const isModalOpen = ref(false);
const editingPlan = ref<any>(null);

const form = useForm({
    name: '',
    price: '',
    courses_limit: 1,
    description: '',
    benefits: [] as string[],
});

function parseBenefits(plan: any): string[] {
    if (!plan.description) return [];
    try {
        const parsed = JSON.parse(plan.description);
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return plan.description ? [plan.description] : [];
    }
}

const openCreate = () => {
    editingPlan.value = null;
    form.reset();
    form.benefits = [];
    isModalOpen.value = true;
};

const openEdit = (plan: any) => {
    editingPlan.value = plan;
    form.name = plan.name;
    form.price = plan.price;
    form.courses_limit = plan.courses_limit;
    form.description = plan.description;
    form.benefits = parseBenefits(plan);
    isModalOpen.value = true;
};

const addBenefit = () => {
    form.benefits.push('');
};

const removeBenefit = (index: number) => {
    form.benefits.splice(index, 1);
};

const submit = () => {
    const payload = {
        name: form.name,
        price: form.price,
        courses_limit: form.courses_limit,
        description: form.description,
        benefits: form.benefits,
    };

    if (editingPlan.value) {
        form.put(`/Admin/Plans/${editingPlan.value.id}`, {
            ...payload,
            onSuccess: () => isModalOpen.value = false
        });
    } else {
        form.post('/Admin/Plans', {
            ...payload,
            onSuccess: () => {
                isModalOpen.value = false;
                form.reset();
                form.benefits = [];
            }
        });
    }
};

function displayBenefits(plan: any): string[] {
    return parseBenefits(plan);
}
</script>

<template>
    <Head>
        <title>Gestion des Abonnements — Formaxo Admin</title>
        <meta name="description" content="Créez et gérez vos offres d'abonnement et plans tarifaires VIP sur Formaxo. Définissez prix, accès illimité et avantages pour vos clients e-learning." />
        <meta property="og:title" content="Gestion des Abonnements — Formaxo Admin" />
        <meta property="og:description" content="Créez et gérez vos offres d'abonnement et plans tarifaires VIP sur Formaxo." />
        <meta property="og:image" content="/logo.jpeg" />
        <meta name="twitter:title" content="Gestion des Abonnements — Formaxo Admin" />
        <meta name="twitter:description" content="Créez et gérez vos offres d'abonnement et plans tarifaires VIP sur Formaxo." />
    </Head>

    <AppLayout>
        <div class="min-h-screen bg-[#020617] text-slate-200">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h1 class="text-4xl font-black text-white tracking-tighter uppercase">Abonnements</h1>
                    <p class="text-indigo-400 font-medium italic">Configurez vos offres commerciales</p>
                </div>
                <button @click="openCreate"
                    class="bg-white text-black px-6 py-3 rounded-2xl font-black flex items-center gap-2 hover:bg-indigo-500 hover:text-white transition-all shadow-xl shadow-white/5">
                    <Plus class="w-5 h-5" /> Nouveau Plan
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div v-for="plan in plans" :key="plan.id"
                    class="relative bg-[#0f172a] border border-slate-800 rounded-xl p-4 group hover:border-indigo-500/50 transition-all duration-500 shadow-2xl overflow-hidden">

                    <div v-if="plan.courses_limit === -1"
                        class="absolute -right-12 top-8 rotate-45 bg-indigo-600 text-white px-12 py-1 text-[10px] font-black uppercase tracking-widest shadow-lg">
                        Unlimited
                    </div>

                    <div class="mb-8">
                        <h3 class="text-xl font-black text-white uppercase tracking-widest mb-2">{{ plan.name }}</h3>
                        <div class="flex items-baseline gap-1">
                            <span class="text-4xl font-black text-white">{{ plan.price }}€</span>
                            <span class="text-slate-500 text-sm">/accès</span>
                        </div>
                    </div>

                    <div class="space-y-3 mb-10">
                        <div class="flex items-center gap-3 text-sm">
                            <CheckCircle2 class="w-5 h-5 text-emerald-500 shrink-0" />
                            <span v-if="plan.courses_limit === -1" class="font-bold flex items-center gap-2">
                                Accès à TOUTES les formations
                                <InfinityIcon class="w-4 h-4" />
                            </span>
                            <span v-else class="font-bold text-slate-300">Accès à {{ plan.courses_limit }} formations</span>
                        </div>
                        <div v-for="(benefit, bi) in displayBenefits(plan)" :key="bi"
                            class="flex items-center gap-3 text-sm">
                            <CheckCircle2 class="w-5 h-5 text-indigo-500 shrink-0" />
                            <span class="text-slate-300 font-medium">{{ benefit }}</span>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-6 border-t border-slate-800/50">
                        <button @click="openEdit(plan)"
                            class="flex-1 flex justify-center py-3 bg-slate-800 rounded-xl text-slate-400 hover:text-white transition-colors">
                            <Edit3 class="w-4 h-4" />
                        </button>
                        <Link :href="`/Admin/Plans/${plan.id}`" method="delete" as="button"
                            class="flex-1 flex justify-center py-3 bg-red-500/10 rounded-xl text-red-500 hover:bg-red-500 hover:text-white transition-all">
                            <Trash2 class="w-4 h-4" />
                        </Link>
                    </div>
                </div>
            </div>

            <div v-if="isModalOpen"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
                <div
                    class="bg-[#0f172a] border border-slate-800 w-full max-w-lg rounded-xl shadow-2xl animate-in zoom-in duration-300">
                    <div class="p-8 max-h-[90vh] overflow-y-auto">
                        <div class="flex justify-between items-center mb-8">
                            <h2 class="text-2xl font-black text-white uppercase">{{ editingPlan ? 'Modifier' : 'Créer' }} un Plan</h2>
                            <button @click="isModalOpen = false" class="text-slate-500 hover:text-white">
                                <X />
                            </button>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-500 ml-2">Nom du Plan</label>
                                <input v-model="form.name" type="text" placeholder="ex: VIP"
                                    class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 text-white outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-500 ml-2">Prix (€)</label>
                                    <input v-model="form.price" type="number"
                                        class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 text-white outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-500 ml-2">Nombre de cours</label>
                                    <div class="relative">
                                        <input v-model="form.courses_limit" type="number"
                                            class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 text-white outline-none focus:ring-2 focus:ring-indigo-500">
                                        <button type="button" @click="form.courses_limit = -1"
                                            class="absolute right-2 top-2 bg-indigo-600 text-[10px] px-2 py-2 rounded-lg font-black uppercase">Max</button>
                                    </div>
                                    <p class="text-[9px] text-slate-600 italic mt-1">Mettre -1 pour un accès illimité.</p>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <label class="text-[10px] font-black uppercase text-slate-500 ml-2 block">Avantages</label>
                                <div v-for="(benefit, index) in form.benefits" :key="index"
                                    class="flex items-center gap-2">
                                    <input v-model="form.benefits[index]" type="text" placeholder="ex: Accès à vie"
                                        class="flex-1 bg-[#020617] border-slate-800 rounded-xl p-3 text-white text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                                    <button type="button" @click="removeBenefit(index)"
                                        class="p-3 bg-red-500/10 rounded-xl text-red-500 hover:bg-red-500 hover:text-white transition-all">
                                        <Trash2 class="w-4 h-4" />
                                    </button>
                                </div>
                                <button type="button" @click="addBenefit"
                                    class="flex items-center gap-2 text-indigo-400 hover:text-white text-xs font-bold uppercase tracking-widest transition-colors">
                                    <Plus class="w-4 h-4" /> Ajouter un avantage
                                </button>
                            </div>

                            <button type="submit" :disabled="form.processing"
                                class="w-full bg-indigo-600 py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-indigo-500 transition-all shadow-lg shadow-indigo-500/20">
                                {{ editingPlan ? 'Enregistrer les modifications' : 'Lancer ce plan' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
