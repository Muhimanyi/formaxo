<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import {
    PlayCircle, Sparkles, Send, Star
} from 'lucide-vue-next';
import PublicNavBar from '@/components/PublicNavBar.vue';
import PublicFooter from '@/components/PublicFooter.vue';
import PayPalButton from '@/components/PayPalButton.vue';

const props = defineProps<{
    formation: any,
}>();

const guestContact = ref('');

const currentUrl = computed(() => typeof window !== 'undefined' ? window.location.href : '');
const origin = computed(() => typeof window !== 'undefined' ? window.location.origin : '');
const shareUrl = currentUrl;
const shareText = computed(() => `Découvre la formation "${props.formation.title}" sur Formaxo !`);

const shareOnWhatsapp = () => {
    window.open(`https://api.whatsapp.com/send?text=${encodeURIComponent(shareText.value + ' ' + shareUrl.value)}`, '_blank');
};

const formatDescription = (text: string) => {
    if (!text) return '';
    return text
        .split('\n')
        .map(line => line.trim())
        .map((line, i, arr) => {
            if (line.startsWith('*')) {
                const content = line.slice(1).trim();
                return (i > 0 ? '<br/>' : '') + '• ' + content;
            }
            return line;
        })
        .join('<br/>');
};

const handlePayPalSuccess = () => {
    window.location.reload();
};

const jsonLd = computed(() => ({
    '@context': 'https://schema.org',
    '@type': 'Course',
    name: props.formation.title,
    description: props.formation.description,
    provider: {
        '@type': 'Organization',
        name: 'Formaxo',
        url: origin.value,
    },
    offers: {
        '@type': 'Offer',
        price: props.formation.price,
        priceCurrency: 'EUR',
        availability: 'https://schema.org/InStock',
    },
    image: props.formation.image_url || '/logo.jpeg',
}));
</script>

<template>
    <Head>
        <title>{{ formation.title }} — Formation Premium</title>
        <link rel="canonical" :href="currentUrl" />
        <meta name="description" :content="formation.description + ' — Formation exclusive disponible sur Formaxo.'" />
        <meta property="og:title" :content="formation.title + ' — Formation Premium | Formaxo'" />
        <meta property="og:description" :content="formation.description" />
        <meta property="og:url" :content="currentUrl" />
        <meta property="og:image" :content="formation.image_url || '/logo.jpeg'" />
        <meta property="og:site_name" content="Formaxo" />
        <meta property="og:type" content="website" />
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" :content="formation.title + ' — Formation Premium | Formaxo'" />
        <meta name="twitter:description" :content="formation.description" />
        <component :is="'script'" type="application/ld+json" v-text="JSON.stringify(jsonLd)" />
    </Head>

    <div class="min-h-screen bg-[#020617] text-slate-100">
        <PublicNavBar />

        <main class="max-w-7xl mx-auto px-6 py-12 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16">

                <div class="lg:col-span-8 space-y-12">

                    <div class="relative rounded-2xl overflow-hidden border border-white/10 aspect-video bg-slate-900 group">
                        <img :src="formation.image_url || 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2070'"
                            class="w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-1000" />
                        <div class="absolute inset-0 bg-gradient-to-t from-[#020617] via-transparent to-transparent"></div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-20 h-20 bg-indigo-600/90 backdrop-blur-md rounded-full flex items-center justify-center shadow-2xl shadow-indigo-500/40 hover:scale-110 transition-all duration-300">
                                <PlayCircle class="w-10 h-10 text-white" />
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center gap-2 text-yellow-500 text-sm">
                            <Star v-for="i in 5" :key="i" class="w-4 h-4 fill-yellow-500" />
                            <span class="font-bold">4.9/5</span>
                        </div>

                        <h1 class="text-2xl md:text-4xl font-black tracking-tight leading-tight">
                            {{ formation.title }}
                        </h1>

                        <div class="flex flex-wrap items-center gap-4">
                            <span class="text-[9px] font-black uppercase tracking-widest text-indigo-400 bg-indigo-500/10 px-3 py-1.5 rounded-full border border-indigo-500/20">
                                {{ formation.category }}
                            </span>
                            <span class="text-[9px] font-black uppercase tracking-widest text-slate-500 flex items-center gap-1">
                                <Sparkles class="w-3 h-3" /> Formation Premium
                            </span>
                        </div>

                        <p class="text-slate-400 leading-relaxed text-base">
                            {{ formation.description }}
                        </p>
                    </div>

                    <div class="flex items-center gap-4 p-5 bg-white/5 border border-white/5 rounded-xl w-fit">
                        <span class="text-xs font-black uppercase tracking-widest text-slate-500">Partager</span>
                        <button @click="shareOnWhatsapp" class="text-slate-400 hover:text-green-500 transition-colors">
                            <Send class="w-5 h-5" />
                        </button>
                    </div>

                    <div v-if="formation.chapters && formation.chapters.length > 0" class="space-y-8">
                        <h3 class="text-xs font-black uppercase tracking-[0.3em] text-indigo-500">Sommaire du programme</h3>

                        <div class="grid gap-4">
                            <div v-for="(chapter, index) in formation.chapters" :key="chapter.id"
                                class="p-6 bg-[#0f172a]/50 border border-slate-800 rounded-xl hover:border-indigo-500/20 transition-all duration-500">
                                <div class="flex gap-6">
                                    <div>
                                        <h4 class="font-bold text-white mb-2">{{ chapter.title }}</h4>
                                        <p class="text-slate-400 text-sm leading-snug" v-html="formatDescription(chapter.description)"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-4">
                    <div class="sticky top-32 space-y-6">
                        <div class="bg-[#0f172a]/50 backdrop-blur-2xl border border-slate-800 rounded-2xl p-6 relative overflow-hidden">
                            <div class="relative z-10">
                                <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-500 block mb-4">Investissement</span>
                                <div class="text-3xl md:text-4xl font-black tracking-tight mb-8">
                                    {{ formation.price }}<span class="text-indigo-500 text-xl">€</span>
                                </div>

                                <div class="space-y-4">
                                    <div class="p-4 bg-indigo-500/10 border border-indigo-500/20 rounded-xl">
                                        <label class="text-[10px] font-black uppercase tracking-widest text-indigo-400 mb-2 block">
                                            Votre identifiant Telegram
                                        </label>
                                        <div class="relative">
                                            <Send class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                                            <input v-model="guestContact" type="text"
                                                placeholder="@votre_telegram"
                                                class="w-full bg-[#020617] border border-slate-700 rounded-xl py-3 pl-10 pr-4 text-white text-sm placeholder:text-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
                                        </div>
                                        <p class="text-[9px] text-slate-500 mt-2">Un administrateur vous enverra la formation sur Telegram</p>
                                    </div>

                                    <PayPalButton
                                        v-if="guestContact.trim()"
                                        :formation-id="formation.id"
                                        :price="formation.price"
                                        :title="formation.title"
                                        :contact="guestContact"
                                        mode="formation"
                                        @success="handlePayPalSuccess" />
                                </div>

                                <div class="mt-8 pt-8 border-t border-white/5 flex flex-wrap justify-center items-center gap-6 opacity-40 hover:opacity-100 transition-opacity">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b5/PayPal.svg" class="h-4" alt="Paypal">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/4/46/Bitcoin.svg" class="h-5" alt="Bitcoin">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Mastercard_2019_logo.svg" class="h-6" alt="Mastercard">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <PublicFooter />
    </div>
</template>
