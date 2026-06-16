<script setup lang="ts">
import { ref } from 'vue';
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    Plus, ChevronRight, ChevronLeft, Save, Trash2, Layers,
    BookOpen, X, Edit3, ImageIcon, Eye
} from 'lucide-vue-next';

const props = defineProps<{
    formations: any[],
    categories: any[]
}>();

// States
const isFormOpen = ref(false);
const editingId = ref<number | null>(null);
const step = ref(1);
const imagePreview = ref<string | null>(null);
const showCategoryInput = ref(false);
const newCategoryName = ref('');

// Formulaire Principal
const form = useForm({
    title: '',
    price: '',
    category: '', // On stocke le nom ici
    description: '',
    image: null as any,
    chapters: [] as { title: string, description: string }[],
    _method: 'POST'
});

// Actions Formation
const openCreate = () => {
    editingId.value = null;
    form.reset();
    form._method = 'POST';
    imagePreview.value = null;
    isFormOpen.value = true;
    step.value = 1;
};

const openEdit = (f: any) => {
    editingId.value = f.id;
    form._method = 'PUT';
    form.title = f.title;
    form.price = f.price;
    form.category = f.category;
    form.description = f.description;
    form.chapters = f.chapters.map((ch: any) => ({
        title: ch.title,
        description: ch.description
    }));
    imagePreview.value = f.image_url || null;
    isFormOpen.value = true;
    step.value = 1;
};

const handleImageChange = (e: any) => {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    const url = editingId.value ? `/Admin/Formations/${editingId.value}` : '/Admin/Formations';
    form.post(url, {
        onSuccess: () => {
            isFormOpen.value = false;
            form.reset();
        }
    });
};

// Actions Catégories
const saveCategory = () => {
    if (!newCategoryName.value) return;
    router.post('/Admin/Categories', { name: newCategoryName.value }, {
        onSuccess: () => {
            newCategoryName.value = '';
        }
    });
};

const deleteCategory = (id: number) => {
    if (confirm('Supprimer cette catégorie ?')) router.delete(`/Admin/Categories/${id}`);
};

const addChapter = () => form.chapters.push({ title: '', description: '' });
const removeChapter = (i: number) => form.chapters.splice(i, 1);
</script>

<template>

    <Head>
        <title>Gestion des Formations — Formaxo Admin</title>
        <meta name="description" content="Créez, modifiez et publiez vos formations premium sur Formaxo. Interface de gestion intuitive avec curriculum, catégories, images et tarifs. Pilotez votre catalogue e-learning." />
        <meta property="og:title" content="Gestion des Formations — Formaxo Admin" />
        <meta property="og:description" content="Créez, modifiez et publiez vos formations premium sur Formaxo." />
        <meta property="og:image" content="/logo.jpeg" />
        <meta name="twitter:title" content="Gestion des Formations — Formaxo Admin" />
        <meta name="twitter:description" content="Créez, modifiez et publiez vos formations premium sur Formaxo." />
    </Head>

    <AppLayout>
        <div class="min-h-screen bg-[#020617] text-slate-200 p-4 md:p-8">

            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                <div>
                    <h1 class="text-4xl font-black text-white tracking-tighter">COURS</h1>
                    <p class="text-indigo-400 font-medium">Gestion du catalogue digital</p>
                </div>

                <div class="flex items-center gap-3">
                    <button @click="showCategoryInput = !showCategoryInput"
                        class="p-3 bg-slate-900 border border-slate-800 rounded-2xl text-slate-400 hover:text-white transition-all">
                        <Layers class="w-6 h-6" />
                    </button>
                    <button v-if="!isFormOpen" @click="openCreate"
                        class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-2xl font-bold flex items-center gap-2 transition-all shadow-lg shadow-indigo-500/20">
                        <Plus class="w-5 h-5" /> Créer une formation
                    </button>
                    <button v-else @click="isFormOpen = false"
                        class="text-slate-400 hover:text-white font-bold flex items-center gap-2">
                        <X class="w-5 h-5" /> Fermer
                    </button>
                </div>
            </div>

            <div v-if="showCategoryInput"
                class="mb-10 p-6 bg-[#0f172a] border border-slate-800 rounded-xl animate-in fade-in slide-in-from-top-4">
                <h3 class="text-white font-bold mb-4 uppercase text-xs tracking-widest text-slate-500">Thématiques
                    disponibles</h3>
                <div class="flex flex-wrap gap-2 mb-6">
                    <div v-for="cat in categories" :key="cat.id"
                        class="flex items-center gap-2 bg-[#020617] border border-slate-800 px-4 py-2 rounded-xl group">
                        <span class="text-sm font-medium">{{ cat.name }}</span>
                        <button @click="deleteCategory(cat.id)"
                            class="text-slate-600 hover:text-red-500 transition-colors">
                            <X class="w-4 h-4" />
                        </button>
                    </div>
                </div>
                <div class="flex gap-2 max-w-md">
                    <input v-model="newCategoryName" type="text" placeholder="Nom de la catégorie..."
                        class="flex-1 bg-[#020617] border-slate-800 rounded-xl px-4 text-white focus:ring-1 focus:ring-indigo-500 outline-none">
                    <button @click="saveCategory"
                        class="bg-indigo-600 px-6 py-2 rounded-xl font-bold text-sm">Ajouter</button>
                </div>
            </div>

            <div v-if="isFormOpen"
                class="max-w-4xl mx-auto bg-[#0f172a] border border-slate-800 rounded-xl overflow-hidden shadow-2xl mb-12">
                <div class="flex bg-[#1e293b]/30 p-6 border-b border-slate-800">
                    <div
                        :class="['flex-1 text-center font-bold text-xs uppercase tracking-tighter transition-colors', step === 1 ? 'text-indigo-400' : 'text-slate-600']">
                        1. Paramètres Généraux</div>
                    <div
                        :class="['flex-1 text-center font-bold text-xs uppercase tracking-tighter transition-colors', step === 2 ? 'text-indigo-400' : 'text-slate-600']">
                        2. Structure du Programme</div>
                </div>

                <form @submit.prevent="submit" class="p-6 md:p-10 space-y-8">
                    <div v-if="step === 1" class="space-y-6 animate-in fade-in duration-500">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-6">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black uppercase text-slate-500 ml-2">Nom du
                                        programme</label>
                                    <input v-model="form.title" type="text"
                                        class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 text-white outline-none focus:ring-2 focus:ring-indigo-500">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black uppercase text-slate-500 ml-2">Tarif
                                            (€)</label>
                                        <input v-model="form.price" type="number"
                                            class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 text-white outline-none">
                                    </div>
                                    <div class="space-y-2">
                                        <label
                                            class="text-[10px] font-black uppercase text-slate-500 ml-2">Thématique</label>
                                        <select v-model="form.category"
                                            class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 text-white outline-none">
                                            <option value="" disabled>Choisir...</option>
                                            <option v-for="cat in categories" :key="cat.id" :value="cat.name">{{
                                                cat.name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase text-slate-500 ml-2">Couverture
                                    (16:9)</label>
                                <div
                                    class="relative h-full min-h-[160px] border-2 border-dashed border-slate-800 rounded-3xl overflow-hidden group hover:border-indigo-500 transition-colors bg-[#020617]">
                                    <input type="file" @input="handleImageChange"
                                        class="absolute inset-0 opacity-0 cursor-pointer z-10">
                                    <img v-if="imagePreview" :src="imagePreview"
                                        class="w-full h-full object-cover opacity-60">
                                    <div v-else
                                        class="absolute inset-0 flex flex-col items-center justify-center text-slate-600">
                                        <ImageIcon class="w-10 h-10 mb-2" />
                                        <span class="text-xs font-bold">Uploader une image</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase text-slate-500 ml-2">Présentation
                                détaillée</label>
                            <textarea v-model="form.description" rows="5"
                                class="w-full bg-[#020617] border-slate-800 rounded-3xl p-6 text-white outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                        </div>
                    </div>

                    <div v-if="step === 2" class="space-y-6 animate-in fade-in duration-500">
                        <div class="flex justify-between items-center px-2">
                            <h3 class="text-xl font-black text-white italic">CURRICULUM</h3>
                            <button type="button" @click="addChapter"
                                class="bg-indigo-500/10 text-indigo-400 px-4 py-2 rounded-xl text-xs font-black uppercase hover:bg-indigo-500/20 transition-all">+
                                Nouveau Module</button>
                        </div>
                        <div class="grid gap-4">
                            <div v-for="(ch, i) in form.chapters" :key="i"
                                class="bg-[#020617] p-6 rounded-xl border border-slate-800 relative group transition-all hover:border-slate-600">
                                <button type="button" @click="removeChapter(i)"
                                    class="absolute -top-2 -right-2 bg-red-500 text-white p-2 rounded-full opacity-0 group-hover:opacity-100 transition-all shadow-xl">
                                    <Trash2 class="w-4 h-4" />
                                </button>
                                <div class="flex items-center gap-4 mb-4">
                                    <span
                                        class="h-8 w-8 rounded-full bg-slate-800 flex items-center justify-center text-xs font-black text-slate-500">{{
                                        i + 1 }}</span>
                                    <input v-model="ch.title" placeholder="Titre du module..."
                                        class="flex-1 bg-transparent border-none text-xl font-bold text-white focus:ring-0 p-0">
                                </div>
                                <textarea v-model="ch.description"
                                    placeholder="Qu'est-ce qu'on apprend dans ce module ?"
                                    class="w-full bg-transparent border-none text-slate-400 text-sm focus:ring-0 p-0 resize-none h-20"></textarea>
                            </div>
                        </div>
                        <div v-if="form.chapters.length === 0"
                            class="text-center py-20 bg-[#020617] rounded-xl border border-dashed border-slate-800 text-slate-600 italic font-medium">
                            Le programme est encore vide...</div>
                    </div>

                    <div class="flex justify-between pt-8 border-t border-slate-800/50">
                        <button v-if="step === 2" @click="step = 1" type="button"
                            class="px-8 py-4 text-slate-500 font-black uppercase text-xs tracking-widest hover:text-white transition-colors flex items-center gap-2">
                            <ChevronLeft class="w-4 h-4" /> Retour
                        </button>
                        <div v-else></div>

                        <button v-if="step === 1" @click="step = 2" type="button"
                            class="bg-white text-black px-10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-slate-200 transition-all flex items-center gap-2 shadow-xl shadow-white/5">Continuer
                            <ChevronRight class="w-4 h-4" />
                        </button>
                        <button v-else type="submit" :disabled="form.processing"
                            class="bg-emerald-500 text-white px-10 py-4 rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-emerald-400 transition-all flex items-center gap-2 shadow-xl shadow-emerald-500/20">
                            {{ editingId ? 'Mettre à jour' : 'Publier le cours' }}
                            <Save class="w-4 h-4" />
                        </button>
                    </div>
                </form>
            </div>

            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="f in formations" :key="f.id"
                    class="bg-[#0f172a] border border-slate-800 rounded-xl overflow-hidden group hover:border-indigo-500/40 transition-all duration-500">
                    <div class="h-60 relative overflow-hidden bg-slate-900">
                        <img :src="f.image_url || '/api/placeholder/400/225'"
                            class="w-full h-full object-cover opacity-80 group-hover:scale-110 group-hover:opacity-100 transition-all duration-1000">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-[#0f172a]/20 to-transparent">
                        </div>
                        <div class="absolute top-6 left-6 flex flex-col gap-2">
                            <span
                                class="bg-indigo-600 text-[10px] font-black uppercase px-3 py-1 rounded-full w-fit shadow-xl">{{
                                f.category }}</span>
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-black text-white mb-3 tracking-tighter">{{ f.title }}</h3>
                        <p class="text-slate-500 text-sm line-clamp-2 mb-8 leading-relaxed font-medium">{{ f.description
                            }}</p>

                        <div class="flex justify-between items-center border-t border-slate-800/50 pt-6">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Prix
                                    d'accès</span>
                                <span class="text-2xl font-black text-white">{{ f.price }}€</span>
                            </div>
                            <div class="flex gap-2">
                                
                                <button @click="openEdit(f)"
                                    class="p-3 bg-indigo-500/10 hover:bg-indigo-500/20 rounded-2xl text-indigo-400 transition-all hover:-translate-y-1">
                                    <Eye class="w-5 h-5" />
                                </button>
                                <Link :href="`/Admin/Formations/${f.id}`" method="delete" as="button"
                                    class="p-3 bg-red-500/10 hover:bg-red-500/20 rounded-2xl text-red-500 transition-all hover:-translate-y-1">
                                    <Trash2 class="w-5 h-5" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </AppLayout>
</template>