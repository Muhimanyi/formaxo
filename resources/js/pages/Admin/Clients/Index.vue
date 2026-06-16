<script setup lang="ts">
import { ref } from 'vue';
import { useForm, Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { User, ShieldCheck, Mail, Phone, Edit2, Check, BookOpen, X, GraduationCap, Plus } from 'lucide-vue-next';

const props = defineProps<{
    clients: any[],
    plans: any[],
    allFormations: any[] // <--- Assure-toi de l'envoyer depuis le Controller
}>();

const editingClient = ref<number | null>(null);
const selectedClientForFormations = ref<any>(null);
const showModal = ref(false);

const form = useForm({
    plan_id: null
});

// Formulaire spécifique pour l'ajout de formation
const formationForm = useForm({
    formation_id: ''
});

const updatePlan = (clientId: number) => {
    form.patch(`/Admin/Clients/${clientId}/plan`, {
        onSuccess: () => editingClient.value = null
    });
};

const openFormationManager = (client: any) => {
    selectedClientForFormations.value = client;
    showModal.value = true;
};

const addFormation = () => {
    formationForm.post(`/Admin/clients/${selectedClientForFormations.value.id}/formations`, {
        onSuccess: () => {
            formationForm.reset();
            // On rafraîchit le client sélectionné dans la modale
            selectedClientForFormations.value = props.clients.find(c => c.id === selectedClientForFormations.value.id);
        }
    });
};

const removeFormation = (formationId: number) => {
    if (confirm('Retirer l\'accès à cette formation ?')) {
        router.delete(`/Admin/Clients/${selectedClientForFormations.value.id}/formations/${formationId}`, {
            onSuccess: () => {
                selectedClientForFormations.value = props.clients.find(c => c.id === selectedClientForFormations.value.id);
            }
        });
    }
};
</script>

<template>

    <Head>
        <title>Gestion des Clients — Formaxo Admin</title>
        <meta name="description" content="Gérez vos clients Formaxo : visualisez les membres, attribuez des abonnements, gérez les accès aux formations. Interface d'administration complète et intuitive." />
        <meta property="og:title" content="Gestion des Clients — Formaxo Admin" />
        <meta property="og:description" content="Gérez vos clients Formaxo : visualisez les membres, attribuez des abonnements." />
        <meta property="og:image" content="/logo.jpeg" />
        <meta name="twitter:title" content="Gestion des Clients — Formaxo Admin" />
        <meta name="twitter:description" content="Gérez vos clients Formaxo : visualisez les membres, attribuez des abonnements." />
    </Head>
    <AppLayout>
        <div class="p-8 bg-[#020617] min-h-screen text-white">

            <div class="flex justify-between items-center mb-10">
                <h1 class="text-3xl font-black uppercase tracking-tighter">Gestion des <span
                        class="text-indigo-500">Clients</span></h1>
                <div class="bg-slate-900 px-4 py-2 rounded-xl border border-slate-800 text-xs font-bold text-slate-400">
                    Total : {{ clients.length }} membres
                </div>
            </div>

            <div class="bg-[#0f172a] rounded-xl border border-slate-800 overflow-hidden shadow-2xl">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900/50 border-b border-slate-800">
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-slate-500">Client</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-slate-500">Contact</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-slate-500">Abonnement &
                                Quota</th>
                            <th class="p-6 text-[10px] font-black uppercase tracking-widest text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/50">
                        <tr v-for="client in clients" :key="client.id"
                            class="hover:bg-slate-800/30 transition-colors group">
                            <td class="p-6">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 rounded-full bg-indigo-600/20 flex items-center justify-center text-indigo-400 font-bold italic">
                                        {{ client.full_name.charAt(0) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-white">{{ client.full_name }}</div>
                                        <div class="text-xs text-slate-500 flex items-center gap-1 italic">
                                            <Mail class="w-3 h-3" /> {{ client.email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-6">
                                <div class="space-y-1">
                                    <div v-if="client.whatsapp"
                                        class="text-[10px] font-bold text-green-500 flex items-center gap-2">
                                        <Phone class="w-3 h-3" /> {{ client.whatsapp }}
                                    </div>
                                    <div v-if="client.telegram_username"
                                        class="text-[10px] font-bold text-sky-400 flex items-center gap-2">
                                        <ShieldCheck class="w-3 h-3" /> @{{ client.telegram_username }}
                                    </div>
                                </div>
                            </td>

                            <td class="p-6">
                                <div v-if="editingClient !== client.id" class="flex flex-col gap-1">
                                    <span v-if="client.plan"
                                        class="px-3 py-1 bg-indigo-500/10 text-indigo-400 border border-indigo-500/20 rounded-lg text-[10px] font-black uppercase tracking-widest w-fit">
                                        {{ client.plan.name }}
                                    </span>
                                    <span v-else class="text-slate-600 italic text-xs">Aucun plan</span>

                                    <div class="text-[9px] font-bold text-slate-500 uppercase mt-1">
                                        Formations : {{ client.formations?.length || 0 }} / {{
                                            client.plan?.courses_limit === -1 ? '∞' : (client.plan?.courses_limit || 0) }}
                                    </div>
                                </div>

                                <div v-else class="flex items-center gap-2">
                                    <select v-model="form.plan_id"
                                        class="bg-[#020617] border-slate-700 rounded-lg text-xs p-2 text-white outline-none focus:ring-1 focus:ring-indigo-500">
                                        <option :value="null">Aucun</option>
                                        <option v-for="plan in plans" :key="plan.id" :value="plan.id">{{ plan.name }}
                                        </option>
                                    </select>
                                    <button @click="updatePlan(client.id)"
                                        class="p-2 bg-green-600 rounded-lg hover:bg-green-500 transition-all">
                                        <Check class="w-4 h-4 text-white" />
                                    </button>
                                </div>
                            </td>

                            <td class="p-6">
                                <div class="flex items-center gap-2">
                                    <button @click="openFormationManager(client)"
                                        class="p-3 bg-slate-800 rounded-xl hover:bg-indigo-600 transition-all group/btn">
                                        <GraduationCap class="w-4 h-4 text-white group-hover/btn:scale-110" />
                                    </button>
                                    <button @click="editingClient = client.id; form.plan_id = client.plan_id"
                                        class="p-3 bg-slate-800 rounded-xl hover:bg-white hover:text-black transition-all group/btn">
                                        <Edit2 class="w-4 h-4 group-hover/btn:scale-110" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="showModal"
            class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-black/80 backdrop-blur-md">
            <div
                class="bg-[#0f172a] border border-slate-800 w-full max-w-2xl rounded-xl p-4 shadow-3xl relative animate-in fade-in zoom-in duration-200">
                <button @click="showModal = false"
                    class="absolute top-8 right-8 text-slate-500 hover:text-white transition-colors">
                    <X class="w-6 h-6" />
                </button>

                <div class="flex items-center gap-4 mb-8">
                    <div
                        class="w-12 h-12 bg-indigo-500/20 rounded-2xl flex items-center justify-center text-indigo-400">
                        <GraduationCap class="w-6 h-6" />
                    </div>
                    <div>
                        <h2 class="text-2xl font-black uppercase tracking-tighter text-white">Accès Formations</h2>
                        <p class="text-slate-500 text-xs font-bold uppercase tracking-widest">{{
                            selectedClientForFormations.full_name }}</p>
                    </div>
                </div>

                <div class="space-y-3 mb-10 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                    <div v-for="f in selectedClientForFormations.formations" :key="f.id"
                        class="flex justify-between items-center p-4 bg-[#020617] text-slate-300 border border-slate-800 rounded-2xl group/item">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                            <span class="text-sm font-bold">{{ f.title }}</span>
                        </div>
                        <button @click="removeFormation(f.id)"
                            class="text-slate-600 hover:text-red-500 p-2 transition-colors">
                            <X class="w-4 h-4" />
                        </button>
                    </div>
                    <p v-if="!selectedClientForFormations.formations?.length"
                        class="text-center py-6 text-slate-600 italic text-sm">
                        Aucune formation débloquée pour le moment.
                    </p>
                </div>

                <div class="pt-8 border-t border-slate-800">
                    <p class="text-[10px] font-black uppercase text-slate-500 tracking-[0.2em] mb-4">Débloquer
                        manuellement</p>
                    <div class="flex gap-3">
                        <select v-model="formationForm.formation_id"
                            class="flex-1 bg-[#020617] border-slate-700 rounded-xl text-xs p-4 text-white focus:ring-1 focus:ring-indigo-500 outline-none">
                            <option value="">Sélectionner une formation...</option>
                            <option v-for="f in allFormations" :key="f.id" :value="f.id">{{ f.title }}</option>
                        </select>
                        <button @click="addFormation" :disabled="!formationForm.formation_id"
                            class="bg-indigo-600 text-white px-6 rounded-xl font-black uppercase text-[10px] tracking-widest hover:bg-indigo-500 disabled:opacity-50 transition-all flex items-center gap-2">
                            <Plus class="w-4 h-4" /> Ajouter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #1e293b;
    border-radius: 10px;
}
</style>