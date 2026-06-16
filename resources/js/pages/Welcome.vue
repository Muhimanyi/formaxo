<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import PublicNavBar from '@/components/PublicNavBar.vue';
import PublicFooter from '@/components/PublicFooter.vue';
import {
    Star, ShoppingCart, ChevronRight, Plus, Minus, Check,
    Infinity as InfinityIcon, ArrowRight, Sparkles, Zap
} from 'lucide-vue-next';

const props = defineProps<{
    plans: any[],
    categories: any[],
    latestFormations: any[],
}>();

const activeFaq = ref<number | null>(null);
const faqs = [
    { q: "Les formations sont-elles à jour ?", a: "Oui. Les formations proposées sur Formaxo sont régulièrement mises à jour afin de rester alignées avec les évolutions du marché, des outils et des stratégies enseignées. Les mises à jour sont incluses sans frais supplémentaires." },
    { q: "Puis-je accéder aux formations immédiatement après le paiement ?", a: "Oui. Une fois le paiement validé, l'accès est immédiat. Vous recevez un accès à votre espace membre où vous pouvez consulter et télécharger le contenu." },
    { q: "Sur quels appareils puis-je suivre les formations ?", a: "Les formations sont accessibles sur Ordinateur (PC / Mac), Tablette et Smartphone. Il suffit d'une connexion internet." },
    { q: "Proposez-vous un support en cas de problème ?", a: "Oui. En cas de problème technique ou de difficulté d'accès, un support est disponible pour vous accompagner. Contactez-nous via la page contact ou notre groupe Telegram." },
];

const testimonials = [
    { name: "Thomas L.", role: "Entrepreneur", text: "Des formations premium à prix cassés, je n'y croyais pas au début. Pourtant, la qualité est au rendez-vous. J'ai suivi la formation Business et j'ai déjà appliqué les stratégies avec des résultats concrets. Formaxo, je recommande les yeux fermés." },
    { name: "Sophie M.", role: "E-commerce", text: "Je cherchais des formations accessibles sans sacrifier la qualité. Formaxo a tenu toutes ses promesses. Les intervenants sont des pros, les contenus sont clairs et immédiatement exploitables." },
    { name: "Karim D.", role: "Créateur de contenu", text: "J'ai suivi les formations YouTube et TikTok. En 3 semaines, j'ai gagné en visibilité et en cohérence sur mes contenus. Le rapport qualité-prix est imbattable." },
    { name: "Laura C.", role: "Chef de projet digital", text: "Avec Formaxo, j'ai pu me former à l'IA et au marketing digital sans exploser mon budget. Les formations sont complètes, bien structurées et vraiment tournées vers la pratique." },
    { name: "Yannick B.", role: "Investisseur", text: "Je suis habituellement méfiant avec les formations en ligne. Mais Formaxo m'a bluffé : du contenu premium, des cas concrets et un suivi impeccable. Et tout ça à prix réduit." },
    { name: "Amira S.", role: "Auto-entrepreneuse", text: "Grâce à Formaxo, j'ai pu me former à l'entreprenariat et au web design sans me ruiner. Les cours sont accessibles même aux débutants, mais suffisamment poussés pour être vraiment utiles." },
];

const steps = [
    { icon: "📂", title: "Choisissez votre formation", desc: "Trouvez la formation idéale dans notre catalogue parmi nos différentes catégories : business, e-commerce, trading, IA et bien plus." },
    { icon: "💳", title: "Procédez au paiement", desc: "Paiement 100% sécurisé. Choisissez parmi plusieurs méthodes (PayPal, carte, etc.) et finalisez votre achat en quelques clics." },
    { icon: "🚀", title: "Accédez à votre formation", desc: "Paiement validé = accès immédiat. Sans complication, sans attente. Profitez de votre formation en toute sérénité." },
];

function parseBenefits(plan: any): string[] {
    if (!plan.description) return [];
    try {
        const parsed = JSON.parse(plan.description);
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [plan.description];
    }
}

const categoryWords = computed(() =>
    props.categories.length > 0
        ? props.categories.map((c: any) => c.name)
        : ["Formation"]
);

const displayedText = ref('');
const wordIndex = ref(0);
const charIndex = ref(0);
const isDeleting = ref(false);
let typeInterval: any;

onMounted(() => {
    typeInterval = setInterval(() => {
        const words = categoryWords.value;
        if (words.length === 0) return;
        const currentWord = words[wordIndex.value % words.length];

        if (isDeleting.value) {
            displayedText.value = currentWord.substring(0, charIndex.value - 1);
            charIndex.value--;
            if (charIndex.value === 0) {
                isDeleting.value = false;
                wordIndex.value = (wordIndex.value + 1) % words.length;
            }
        } else {
            displayedText.value = currentWord.substring(0, charIndex.value + 1);
            charIndex.value++;
            if (charIndex.value === currentWord.length) {
                setTimeout(() => { isDeleting.value = true; }, 1500);
            }
        }
    }, 100);
});

onUnmounted(() => {
    clearInterval(typeInterval);
});

const vipSteps = [
    { icon: "🗂️", num: "1", title: "Explorez les formations", desc: "Parcourez l'ensemble du catalogue Formaxo : business, e-commerce, marketing, investissement, IA, et plus encore." },
    { icon: "💎", num: "2", title: "Devenez VIP", desc: "Débloquez un accès complet à toutes les formations actuelles et futures. Accès VIP et débloquez un accès complet." },
    { icon: "🚀", num: "3", title: "Apprenez à votre rythme", desc: "Une fois VIP, accédez immédiatement à l'intégralité de nos formations – où que vous soyez, quel que soit l'appareil." },
];
</script>

<template>
    <Head>
        <title>Formaxo — Formations Premium à Prix Réduit</title>
        <link rel="canonical" href="https://formaxo.com" />
        <meta name="description" content="Formaxo, la plateforme e-learning N°1 pour les passionnés et les ambitieux. Formations professionnelles premium, cours en ligne expert, accès illimité." />
        <meta property="og:title" content="Formaxo — Formations Premium à Prix Réduit" />
        <meta property="og:description" content="Formaxo, la plateforme e-learning N°1. Formations professionnelles premium à petit prix." />
        <meta property="og:url" content="https://formaxo.com" />
        <meta property="og:image" content="/logo.jpeg" />
        <meta property="og:site_name" content="Formaxo" />
        <meta property="og:type" content="website" />
        <meta name="twitter:title" content="Formaxo — Formations Premium à Prix Réduit" />
        <meta name="twitter:description" content="Formaxo, la plateforme e-learning N°1. Formations professionnelles premium à petit prix." />
    </Head>

    <div class="min-h-screen bg-[#020617] text-slate-100 selection:bg-indigo-500/40">
        <PublicNavBar />

        <section class="relative min-h-[90vh] flex items-center overflow-hidden pt-20">
            <div class="absolute inset-0 hero-mesh"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-[#020617]/20 via-[#020617]/70 to-[#020617]"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-6 w-full">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <div class="flex items-center gap-1">
                                <Star v-for="i in 5" :key="i" class="w-4 h-4 fill-yellow-500 text-yellow-500" />
                            </div>
                            <span class="text-yellow-500 text-sm font-bold">4.9/5</span>
                            <span class="text-slate-500 text-sm">★ sur +120 Avis Clients</span>
                        </div>

                        <h1 class="text-3xl md:text-5xl font-black tracking-tight leading-[1.1] mb-6">
                            Les meilleures formations
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-purple-400 to-cyan-400 h-[1.2em]">
                                <span>{{ displayedText }}</span>
                                <span class="inline-block w-[3px] h-[1em] bg-indigo-400 ml-1 animate-pulse align-middle"></span>
                            </span>
                            à prix réduit
                        </h1>

                        <p class="text-slate-400 text-base md:text-lg leading-relaxed mb-10 max-w-xl">
                            Des formations haut de gamme à petit prix. Le savoir de qualité ne devrait pas être un luxe. Chez nous, vous progressez sans exploser votre budget.
                        </p>

                        <Link href="/formations"
                            class="inline-flex items-center gap-3 bg-indigo-600 hover:bg-indigo-500 text-white px-10 py-5 rounded-xl text-xs font-black uppercase tracking-[0.2em] hover:scale-105 active:scale-95 transition-all shadow-2xl shadow-indigo-500/20">
                            <Zap class="w-4 h-4" />
                            Voir nos Formations
                            <ArrowRight class="w-4 h-4" />
                        </Link>
                    </div>

                    <div class="hidden lg:block relative">
                        <div class="relative w-full aspect-square">
                            <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/20 to-purple-500/20 rounded-full blur-[80px] animate-pulse"></div>
                            <div class="relative z-10 w-full h-full rounded-2xl overflow-hidden shadow-2xl border border-white/10">
                                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/10 to-transparent"></div>
                                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop"
                                    class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 relative">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-2xl md:text-4xl font-black tracking-tight mb-4">
                        Comment ça marche ?
                    </h2>
                    <p class="text-slate-400 max-w-2xl mx-auto">
                        En seulement 3 étapes simples, accédez immédiatement à votre formation et soyez prêt à booster votre croissance.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="(step, i) in steps" :key="i"
                        class="relative bg-[#0f172a]/50 border border-slate-800 rounded-2xl p-8 text-center group hover:border-indigo-500/30 transition-all duration-500">
                        <div class="text-5xl mb-6">{{ step.icon }}</div>
                        <h3 class="text-lg font-black uppercase tracking-wider mb-3">{{ step.title }}</h3>
                        <p class="text-slate-400 text-sm leading-relaxed">{{ step.desc }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 border-t border-white/5">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-2xl md:text-4xl font-black tracking-tight mb-4">Nos formations</h2>
                    <p class="text-slate-400">Découvrez le catalogue complet de toutes nos formations disponibles.</p>
                </div>

                <div class="flex flex-wrap justify-center gap-3 mb-16">
                    <Link href="/formations"
                        class="px-5 py-2.5 bg-indigo-600 text-white rounded-full text-xs font-black uppercase tracking-widest hover:scale-105 transition-all">
                        Tout voir
                    </Link>
                    <Link v-for="cat in categories" :key="cat.id"
                        :href="`/formations?category=${cat.name}`"
                        class="px-5 py-2.5 bg-slate-800 text-slate-300 rounded-full text-xs font-bold uppercase tracking-widest hover:bg-slate-700 hover:text-white transition-all">
                        {{ cat.name }}
                    </Link>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div v-for="f in latestFormations" :key="f.id"
                        class="group bg-[#0f172a] border border-slate-800 rounded-2xl overflow-hidden hover:border-indigo-500/30 transition-all duration-500 hover:-translate-y-1">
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

                            <h3 class="text-base font-black text-white mb-6 leading-snug line-clamp-2">{{ f.title }}</h3>

                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-black text-white">{{ f.price }}<span class="text-indigo-500 text-base">€</span></span>
                                </div>
                                <Link :href="`/formations/${f.slug}`"
                                    class="bg-indigo-600 hover:bg-indigo-500 text-white text-[9px] font-black uppercase tracking-widest px-5 py-3 rounded-xl transition-all">
                                    Acheter
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-12">
                    <Link href="/formations"
                        class="inline-flex items-center gap-2 text-indigo-400 hover:text-white text-sm font-bold uppercase tracking-widest transition-colors">
                        Voir toutes nos formations
                        <ChevronRight class="w-4 h-4" />
                    </Link>
                </div>
            </div>
        </section>

        <section class="py-24 border-t border-white/5 bg-[#050b1d]/30">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <div class="inline-flex items-center gap-2 bg-yellow-500/10 border border-yellow-500/20 px-5 py-2 rounded-full mb-6">
                        <Sparkles class="w-4 h-4 text-yellow-500" />
                        <span class="text-[9px] font-black uppercase tracking-[0.2em] text-yellow-500">Offre Premium</span>
                    </div>
                    <h2 class="text-2xl md:text-4xl font-black tracking-tight mb-4">
                        Devenez VIP et accédez à <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500">toutes nos formations</span> – sans limite.
                    </h2>
                    <p class="text-slate-400 max-w-2xl mx-auto">
                        Bénéficiez d'un accès illimité à vie à l'ensemble de nos formations exclusives, incluant toutes les mises à jour et nouveautés futures.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                    <div v-for="(step, i) in vipSteps" :key="i"
                        class="relative bg-[#0f172a]/50 border border-slate-800 rounded-2xl p-8 text-center group hover:border-yellow-500/30 transition-all duration-500">
                        <div class="w-16 h-16 bg-gradient-to-br from-yellow-500/20 to-orange-500/20 rounded-2xl flex items-center justify-center mx-auto mb-6 text-3xl">
                            {{ step.icon }}
                        </div>
                        <h3 class="text-lg font-black uppercase tracking-wider mb-3">
                            <span class="text-yellow-500">{{ step.num }}.</span> {{ step.title }}
                        </h3>
                        <p class="text-slate-400 text-sm leading-relaxed">{{ step.desc }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                    <div v-for="plan in plans" :key="plan.id"
                        class="relative bg-[#0f172a] border border-slate-800 rounded-2xl p-8 text-center transition-all duration-500 hover:border-yellow-500/30 hover:-translate-y-2 group">
                        <h3 class="text-xs font-black uppercase tracking-[0.3em] text-yellow-500 mb-2">{{ plan.name }}</h3>
                        <div class="text-3xl font-black mb-6">{{ plan.price }}<span class="text-indigo-500 text-lg">€</span></div>

                        <ul class="space-y-3 mb-8 text-left">
                            <li v-for="(benefit, bi) in parseBenefits(plan)" :key="bi"
                                class="flex items-start gap-3 text-sm text-slate-300">
                                <Check class="w-5 h-5 text-green-500 shrink-0 mt-0.5" />
                                <span>{{ benefit }}</span>
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-300">
                                <Check class="w-5 h-5 text-green-500 shrink-0 mt-0.5" />
                                <span v-if="plan.courses_limit === -1">Accès illimité à toutes les formations</span>
                                <span v-else>{{ plan.courses_limit }} formations incluses</span>
                            </li>
                        </ul>

                        <Link href="/vip"
                            class="block w-full py-4 bg-gradient-to-r from-yellow-500 to-orange-500 text-black rounded-xl font-black uppercase text-xs tracking-widest hover:scale-105 transition-all shadow-lg shadow-yellow-500/20">
                            En savoir plus
                        </Link>
                    </div>
                </div>

                <div class="text-center mt-8">
                    <Link href="/vip"
                        class="inline-flex items-center gap-2 text-yellow-500 hover:text-white text-sm font-bold uppercase tracking-widest transition-colors">
                        En Savoir Plus sur l'Offre VIP
                        <ArrowRight class="w-4 h-4" />
                    </Link>
                </div>
            </div>
        </section>

        <section class="py-24 border-t border-white/5">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-2xl md:text-4xl font-black tracking-tight mb-4">Ce que nos clients disent</h2>
                    <p class="text-slate-400">Comme plus de 120 clients malins, profitez de formations de qualité à prix cassés. À vous de jouer.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div v-for="(t, i) in testimonials" :key="i"
                        class="bg-[#0f172a]/50 border border-slate-800 rounded-2xl p-8 hover:border-indigo-500/20 transition-all duration-500">
                        <div class="flex items-center gap-1 mb-4">
                            <Star v-for="s in 5" :key="s" class="w-3 h-3 fill-yellow-500 text-yellow-500" />
                        </div>
                        <p class="text-slate-400 text-sm leading-relaxed mb-6 italic">"{{ t.text }}"</p>
                        <div>
                            <p class="text-white font-bold text-sm">{{ t.name }}</p>
                            <p class="text-slate-500 text-xs font-medium">{{ t.role }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 border-t border-white/5 bg-[#050b1d]/30">
            <div class="max-w-4xl mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="text-2xl md:text-4xl font-black tracking-tight mb-4">❓ Questions Fréquentes</h2>
                </div>

                <div class="space-y-4">
                    <div v-for="(faq, i) in faqs" :key="i"
                        class="bg-[#020617] border border-slate-800 rounded-xl overflow-hidden transition-all duration-500 hover:border-indigo-500/30">
                        <button @click="activeFaq = activeFaq === i ? null : i"
                            class="w-full p-6 text-left flex justify-between items-center gap-4">
                            <span class="text-sm font-bold text-white" :class="{ 'text-indigo-400': activeFaq === i }">{{ faq.q }}</span>
                            <Plus class="w-5 h-5 text-slate-500 shrink-0 transition-transform duration-300"
                                :class="{ 'rotate-45 text-indigo-500': activeFaq === i }" />
                        </button>
                        <Transition name="expand">
                            <div v-if="activeFaq === i" class="px-6 pb-6 text-slate-400 text-sm leading-relaxed">
                                {{ faq.a }}
                            </div>
                        </Transition>
                    </div>
                </div>
            </div>
        </section>

        <PublicFooter />
    </div>
</template>

<style scoped>
.hero-mesh {
    background:
        radial-gradient(ellipse 80% 50% at 0% 50%, rgba(99, 102, 241, 0.15) 0%, transparent 70%),
        radial-gradient(ellipse 80% 50% at 100% 50%, rgba(168, 85, 247, 0.15) 0%, transparent 70%),
        radial-gradient(ellipse 60% 80% at 50% 0%, rgba(6, 182, 212, 0.1) 0%, transparent 70%),
        radial-gradient(ellipse 60% 80% at 50% 100%, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
    animation: meshShift 12s ease-in-out infinite alternate;
}

@keyframes meshShift {
    0% {
        transform: scale(1) rotate(0deg);
        filter: hue-rotate(0deg);
    }
    50% {
        transform: scale(1.1) rotate(2deg);
        filter: hue-rotate(10deg);
    }
    100% {
        transform: scale(1) rotate(-2deg);
        filter: hue-rotate(-5deg);
    }
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 2s ease-in-out;
}

.expand-enter-active,
.expand-leave-active {
    transition: all 0.4s ease-in-out;
    max-height: 200px;
}

.expand-enter-from,
.expand-leave-to {
    max-height: 0;
    opacity: 0;
    transform: translateY(-10px);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
