<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import PublicNavBar from '@/components/PublicNavBar.vue';
import PublicFooter from '@/components/PublicFooter.vue';
import PayPalButton from '@/components/PayPalButton.vue';
import {
    Check, Plus, Sparkles, Shield, Zap, X, Send
} from 'lucide-vue-next';

const props = defineProps<{
    plans: any[]
}>();

const selectedPlan = ref<any>(null);
const telegramContact = ref('');

const faqs = [
    { q: "Les formations sont-elles à jour ?", a: "Oui. Les formations proposées sur Formaxo sont régulièrement mises à jour afin de rester alignées avec les évolutions du marché, des outils et des stratégies enseignées. Les mises à jour sont incluses sans frais supplémentaires." },
    { q: "Puis-je accéder aux formations immédiatement après le paiement ?", a: "Oui. Une fois le paiement validé, l'accès est immédiat via votre espace membre." },
    { q: "Sur quels appareils puis-je suivre les formations ?", a: "Les formations sont accessibles sur Ordinateur (PC / Mac), Tablette et Smartphone. Il suffit d'une connexion internet." },
    { q: "Proposez-vous un support en cas de problème ?", a: "Oui. En cas de problème technique ou de difficulté d'accès, un support est disponible pour vous accompagner." },
];

const activeFaq = ref<number | null>(null);

function parseBenefits(plan: any): string[] {
    if (!plan.description) return [];
    try {
        const parsed = JSON.parse(plan.description);
        return Array.isArray(parsed) ? parsed : [];
    } catch {
        return [plan.description];
    }
}

const openPayModal = (plan: any) => {
    selectedPlan.value = plan;
    telegramContact.value = '';
};

const closePayModal = () => {
    selectedPlan.value = null;
};

const handlePayPalSuccess = () => {
    closePayModal();
    window.location.reload();
};
</script>

<template>
    <Head>
        <title>Offre VIP — Formaxo | Accès Illimité à Toutes les Formations</title>
        <link rel="canonical" href="https://formaxo.com/vip" />
        <meta name="description" content="Devenez membre VIP Formaxo et accédez à toutes nos formations premium sans limite. Accès à vie, mises à jour incluses, communauté Telegram privée." />
        <meta property="og:title" content="Offre VIP — Formaxo | Accès Illimité" />
        <meta property="og:description" content="Accédez à toutes nos formations premium sans limite avec l'offre VIP Formaxo." />
        <meta property="og:url" content="https://formaxo.com/vip" />
        <meta property="og:image" content="/logo.jpeg" />
        <meta property="og:site_name" content="Formaxo" />
        <meta property="og:type" content="website" />
        <meta name="twitter:title" content="Offre VIP — Formaxo | Accès Illimité" />
        <meta name="twitter:description" content="Accédez à toutes nos formations premium sans limite avec l'offre VIP Formaxo." />
    </Head>

    <div class="min-h-screen bg-[#020617] text-slate-100">
        <PublicNavBar />

        <main class="pt-32 pb-20">
            <div class="max-w-5xl mx-auto px-6 text-center mb-20">
                <div class="inline-flex items-center gap-2 bg-yellow-500/10 border border-yellow-500/20 px-5 py-2 rounded-full mb-6">
                    <Sparkles class="w-4 h-4 text-yellow-500" />
                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-yellow-500">Offre Premium</span>
                </div>

                <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-6">
                    Accédez au <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500">Canal VIP</span> Formaxo
                </h1>
                <p class="text-slate-400 text-lg max-w-2xl mx-auto">
                    Toutes les meilleures formations business – et toutes les futures – pour le prix d'une seule.
                </p>
            </div>

            <div class="max-w-5xl mx-auto px-6 mb-20">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div v-for="plan in plans" :key="plan.id"
                        class="relative bg-[#0f172a] border border-slate-800 rounded-2xl p-8 text-center transition-all duration-500 hover:border-yellow-500/30 hover:-translate-y-2 group">
                        <div class="text-xs font-black uppercase tracking-[0.3em] text-yellow-500 mb-4">{{ plan.name }}</div>
                        <div class="text-4xl font-black mb-2">{{ plan.price }}<span class="text-indigo-500 text-xl">€</span></div>
                        <p class="text-slate-500 text-xs font-medium uppercase tracking-widest mb-8">
                            <template v-if="plan.courses_limit === -1">Accès illimité</template>
                            <template v-else>{{ plan.courses_limit }} formations</template>
                        </p>

                        <ul class="space-y-4 mb-10 text-left">
                            <li v-for="(benefit, bi) in parseBenefits(plan)" :key="bi"
                                class="flex items-start gap-3 text-sm text-slate-300">
                                <Check class="w-5 h-5 text-green-500 shrink-0 mt-0.5" />
                                <span>{{ benefit }}</span>
                            </li>
                            <li class="flex items-start gap-3 text-sm text-slate-300">
                                <Check class="w-5 h-5 text-green-500 shrink-0 mt-0.5" />
                                <span v-if="plan.courses_limit === -1">Accès illimité à toutes les formations</span>
                                <span v-else>Accès à {{ plan.courses_limit }} formations</span>
                            </li>
                        </ul>

                        <button @click="openPayModal(plan)"
                            class="w-full py-5 bg-gradient-to-r from-yellow-500 to-orange-500 text-black rounded-2xl font-black uppercase text-xs tracking-widest hover:scale-105 transition-all shadow-xl shadow-yellow-500/20">
                            Acheter l'offre {{ plan.name }}
                        </button>

                        <div class="mt-6 flex items-center justify-center gap-4 text-xs text-slate-500">
                            <span class="flex items-center gap-1"><Shield class="w-3 h-3" /> Paiement sécurisé</span>
                            <span class="flex items-center gap-1"><Zap class="w-3 h-3" /> Accès instantané</span>
                        </div>
                    </div>
                </div>
            </div>

            <section class="max-w-4xl mx-auto px-6 pt-20 border-t border-white/5">
                <div class="text-center mb-12">
                    <h2 class="text-2xl md:text-3xl font-black tracking-tight mb-4">Questions Fréquentes</h2>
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
            </section>
        </main>

        <div v-if="selectedPlan"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
            @click.self="closePayModal">
            <div class="bg-[#0f172a] border border-slate-800 w-full max-w-md rounded-2xl p-8 shadow-2xl animate-in zoom-in duration-300">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-black uppercase tracking-wider">Finaliser l'achat</h3>
                    <button @click="closePayModal" class="text-slate-500 hover:text-white transition-colors">
                        <X class="w-5 h-5" />
                    </button>
                </div>

                <div class="mb-6 p-4 bg-slate-800/50 rounded-xl">
                    <p class="text-xs text-slate-500 uppercase tracking-widest font-bold">Offre sélectionnée</p>
                    <p class="text-white font-black text-lg mt-1">{{ selectedPlan.name }}</p>
                    <p class="text-2xl font-black mt-2">{{ selectedPlan.price }}<span class="text-indigo-500 text-base">€</span></p>
                </div>

                <div class="mb-4 p-4 bg-indigo-500/10 border border-indigo-500/20 rounded-xl">
                    <label class="text-[10px] font-black uppercase tracking-widest text-indigo-400 mb-2 block">
                        Votre identifiant Telegram
                    </label>
                    <div class="relative">
                        <Send class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" />
                        <input v-model="telegramContact" type="text"
                            placeholder="@votre_telegram"
                            class="w-full bg-[#020617] border border-slate-700 rounded-xl py-3 pl-10 pr-4 text-white text-sm placeholder:text-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
                    </div>
                    <p class="text-[9px] text-slate-500 mt-2">Un administrateur vous contactera pour vous donner accès</p>
                </div>

                <PayPalButton
                    v-if="telegramContact.trim()"
                    :plan-id="selectedPlan.id"
                    :price="selectedPlan.price"
                    :title="selectedPlan.name"
                    :contact="telegramContact"
                    mode="plan"
                    @success="handlePayPalSuccess" />
            </div>
        </div>

        <PublicFooter />
    </div>
</template>

<style scoped>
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
</style>
