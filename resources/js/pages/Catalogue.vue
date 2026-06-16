<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import PublicNavBar from '@/components/PublicNavBar.vue';
import PublicFooter from '@/components/PublicFooter.vue';
import {
    Search, Star, ChevronRight, ShoppingCart, ArrowRight
} from 'lucide-vue-next';

const props = defineProps<{
    formations: any,
    categories: any[],
    currentCategory: string | null,
}>();

const testimonials = [
    { name: "Thomas L.", role: "Entrepreneur", text: "Des formations premium à prix cassés, je n'y croyais pas au début. Pourtant, la qualité est au rendez-vous." },
    { name: "Sophie M.", role: "E-commerce", text: "Je cherchais des formations accessibles sans sacrifier la qualité. Formaxo a tenu toutes ses promesses." },
    { name: "Karim D.", role: "Créateur de contenu", text: "J'ai suivi les formations YouTube et TikTok. En 3 semaines, j'ai gagné en visibilité." },
    { name: "Laura C.", role: "Chef de projet digital", text: "Avec Formaxo, j'ai pu me former à l'IA et au marketing digital sans exploser mon budget." },
];
</script>

<template>
    <Head>
        <title>Nos formations — Formaxo | Formations Premium à Prix Réduit</title>
        <link rel="canonical" href="https://formaxo.com/formations" />
        <meta name="description" content="Découvrez notre catalogue de formations professionnelles premium sur Formaxo. Cours en ligne experts par catégorie, accès illimité, prix accessibles." />
        <meta property="og:title" content="Nos formations — Formaxo | Formations Premium" />
        <meta property="og:description" content="Explorez notre sélection de formations professionnelles premium. Cours en ligne experts, accès immédiat." />
        <meta property="og:url" content="https://formaxo.com/formations" />
        <meta property="og:type" content="website" />
        <meta property="og:image" content="/logo.jpeg" />
        <meta property="og:site_name" content="Formaxo" />
        <meta name="twitter:title" content="Nos formations — Formaxo | Formations Premium" />
        <meta name="twitter:description" content="Explorez notre sélection de formations professionnelles premium. Cours en ligne experts, accès immédiat." />
    </Head>

    <div class="min-h-screen bg-[#020617] text-slate-100">
        <PublicNavBar />

        <main class="pt-32 pb-20">
            <div class="max-w-7xl mx-auto px-6 mb-12">
                <div class="flex items-center gap-2 mb-4">
                    <Star v-for="i in 5" :key="i" class="w-4 h-4 fill-yellow-500 text-yellow-500" />
                    <span class="text-yellow-500 text-sm font-bold ml-1">4.9/5</span>
                    <span class="text-slate-500 text-sm">★ sur +120 Avis Clients</span>
                </div>
                <h1 class="text-2xl md:text-4xl font-black tracking-tight mb-4">Nos formations</h1>
                <p class="text-slate-400 max-w-2xl">Découvrez le catalogue complet de toutes nos formations disponibles.</p>
            </div>

            <section class="mb-12">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="flex flex-wrap gap-3">
                        <Link href="/formations"
                            class="px-5 py-2.5 rounded-full text-xs font-black uppercase tracking-widest transition-all"
                            :class="!currentCategory ? 'bg-indigo-600 text-white' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white'">
                            Tout voir
                        </Link>
                        <Link v-for="cat in categories" :key="cat.id"
                            :href="`/formations?category=${cat.name}`"
                            class="px-5 py-2.5 rounded-full text-xs font-black uppercase tracking-widest transition-all"
                            :class="currentCategory === cat.name ? 'bg-indigo-600 text-white' : 'bg-slate-800 text-slate-400 hover:bg-slate-700 hover:text-white'">
                            {{ cat.name }}
                        </Link>
                    </div>
                </div>
            </section>

            <section class="max-w-7xl mx-auto px-6">
                <div v-if="formations.data.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="f in formations.data" :key="f.id"
                        class="group bg-[#0f172a] border border-slate-800 rounded-2xl overflow-hidden transition-all duration-500 hover:border-indigo-500/30 hover:-translate-y-1">

                        <div class="relative h-56 overflow-hidden">
                            <img :src="f.image_url || 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=2072&auto=format&fit=crop'"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a] via-transparent to-transparent"></div>
                        </div>

                        <div class="p-6">
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-[9px] font-black uppercase tracking-widest text-indigo-400 bg-indigo-500/10 px-3 py-1 rounded-full">
                                    {{ f.category }}
                                </span>
                            </div>

                            <h3 class="text-base font-black text-white mb-3 leading-snug">{{ f.title }}</h3>

                            <p class="text-slate-500 text-sm line-clamp-2 mb-6 leading-relaxed">{{ f.description }}</p>

                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-black text-white">{{ f.price }}<span class="text-indigo-500 text-base">€</span></span>
                                </div>
                                <Link :href="`/formations/${f.slug}`"
                                    class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white text-[9px] font-black uppercase tracking-widest px-5 py-3 rounded-xl transition-all">
                                    Acheter
                                    <ShoppingCart class="w-3 h-3" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="text-center py-40 border border-dashed border-slate-800 rounded-xl">
                    <Search class="w-12 h-12 text-slate-700 mx-auto mb-4" />
                    <p class="text-slate-500 font-bold uppercase tracking-widest">Aucune formation trouvée dans cette catégorie.</p>
                </div>

                <div v-if="formations.links && formations.links.length > 3" class="mt-20 flex justify-center items-center gap-4">
                    <template v-for="(link, k) in formations.links" :key="k">
                        <Link v-if="link.url" :href="link.url" v-html="link.label"
                            class="px-6 py-3 rounded-xl border text-xs font-black uppercase tracking-widest transition-all"
                            :class="{
                                'bg-indigo-600 border-indigo-500 text-white': link.active,
                                'bg-slate-900 border-slate-800 text-slate-500 hover:text-white': !link.active
                            }" />
                    </template>
                </div>
            </section>

            <section class="mt-32 py-24 border-t border-white/5">
                <div class="max-w-6xl mx-auto px-6">
                    <div class="text-center mb-12">
                        <h2 class="text-2xl md:text-3xl font-black tracking-tight mb-4">Nos clients en parlent</h2>
                        <p class="text-slate-400">Comme +120 autres clients malins, bénéficiez aussi de vos formations à prix cassé</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div v-for="(t, i) in testimonials" :key="i"
                            class="bg-[#0f172a]/50 border border-slate-800 rounded-2xl p-8 hover:border-indigo-500/20 transition-all duration-500">
                            <div class="flex items-center gap-1 mb-4">
                                <Star v-for="s in 5" :key="s" class="w-3 h-3 fill-yellow-500 text-yellow-500" />
                            </div>
                            <p class="text-slate-400 text-sm leading-relaxed mb-6 italic">"{{ t.text }}"</p>
                            <p class="text-white font-bold text-sm">{{ t.name }} <span class="text-slate-500 font-medium">– {{ t.role }}</span></p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <PublicFooter />
    </div>
</template>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
