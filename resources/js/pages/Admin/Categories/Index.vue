<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { Plus, Trash2, Edit3, X, CheckCircle2, Tag } from 'lucide-vue-next';

const props = defineProps<{ categories: any[] }>();

const isModalOpen = ref(false);
const editingCategory = ref<any>(null);

const form = useForm({ name: '' });

const openCreate = () => {
    editingCategory.value = null;
    form.reset();
    isModalOpen.value = true;
};

const openEdit = (cat: any) => {
    editingCategory.value = cat;
    form.name = cat.name;
    isModalOpen.value = true;
};

const submit = () => {
    if (editingCategory.value) {
        form.put(`/Admin/Categories/${editingCategory.value.id}`, {
            onSuccess: () => isModalOpen.value = false
        });
    } else {
        form.post('/Admin/Categories', {
            onSuccess: () => {
                isModalOpen.value = false;
                form.reset();
            }
        });
    }
};
</script>

<template>
    <Head>
        <title>Catégories — Formaxo Admin</title>
        <meta name="description" content="Gérez les catégories de formations de votre plateforme Formaxo. Ajoutez, modifiez et organisez vos thématiques e-learning depuis le panneau d'administration." />
        <meta property="og:title" content="Catégories — Formaxo Admin" />
        <meta property="og:description" content="Gérez les catégories de formations de votre plateforme Formaxo." />
    </Head>

    <AppLayout>
        <div class="min-h-screen bg-[#020617] text-slate-200">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h1 class="text-4xl font-black text-white tracking-tighter uppercase">Catégories</h1>
                    <p class="text-indigo-400 font-medium italic">Gérez les catégories de formations</p>
                </div>
                <button @click="openCreate"
                    class="bg-white text-black px-6 py-3 rounded-2xl font-black flex items-center gap-2 hover:bg-indigo-500 hover:text-white transition-all shadow-xl shadow-white/5">
                    <Plus class="w-5 h-5" /> Nouvelle Catégorie
                </button>
            </div>

            <div class="bg-[#0f172a] border border-slate-800 rounded-xl overflow-hidden">
                <div v-if="categories.length === 0" class="p-12 text-center">
                    <Tag class="w-12 h-12 text-slate-700 mx-auto mb-4" />
                    <p class="text-slate-500 font-bold uppercase tracking-widest">Aucune catégorie</p>
                </div>

                <div v-else class="divide-y divide-slate-800">
                    <div v-for="cat in categories" :key="cat.id"
                        class="flex items-center justify-between p-6 hover:bg-slate-800/30 transition-colors group">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-indigo-600/10 rounded-xl flex items-center justify-center">
                                <Tag class="w-5 h-5 text-indigo-400" />
                            </div>
                            <div>
                                <p class="text-white font-bold">{{ cat.name }}</p>
                                <p class="text-slate-500 text-xs font-medium">/{{ cat.slug }}</p>
                            </div>
                        </div>
                        <div class="flex gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button @click="openEdit(cat)"
                                class="p-3 bg-slate-800 rounded-xl text-slate-400 hover:text-white transition-colors">
                                <Edit3 class="w-4 h-4" />
                            </button>
                            <Link :href="`/Admin/Categories/${cat.id}`" method="delete" as="button"
                                class="p-3 bg-red-500/10 rounded-xl text-red-500 hover:bg-red-500 hover:text-white transition-all">
                                <Trash2 class="w-4 h-4" />
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="isModalOpen"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
                <div class="bg-[#0f172a] border border-slate-800 w-full max-w-md rounded-xl shadow-2xl animate-in zoom-in duration-300">
                    <div class="p-8">
                        <div class="flex justify-between items-center mb-8">
                            <h2 class="text-2xl font-black text-white uppercase">
                                {{ editingCategory ? 'Modifier' : 'Créer' }} une Catégorie
                            </h2>
                            <button @click="isModalOpen = false" class="text-slate-500 hover:text-white">
                                <X />
                            </button>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-500 ml-2">Nom</label>
                                <input v-model="form.name" type="text" placeholder="ex: Intelligence Artificielle"
                                    class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 text-white outline-none focus:ring-2 focus:ring-indigo-500">
                                <p v-if="form.errors.name" class="text-red-400 text-xs font-bold mt-1 ml-2">{{ form.errors.name }}</p>
                            </div>

                            <button type="submit" :disabled="form.processing"
                                class="w-full bg-indigo-600 py-4 rounded-2xl font-black uppercase tracking-widest hover:bg-indigo-500 transition-all shadow-lg shadow-indigo-500/20">
                                {{ editingCategory ? 'Enregistrer' : 'Créer la catégorie' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
