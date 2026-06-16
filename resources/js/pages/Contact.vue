<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import PublicNavBar from '@/components/PublicNavBar.vue';
import PublicFooter from '@/components/PublicFooter.vue';
import { Mail, MessageSquare, Send, CheckCircle, Star } from 'lucide-vue-next';
import { computed } from 'vue';

const form = useForm({
    name: '',
    email: '',
    message: '',
});

const submit = () => {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head>
        <title>Contact — Formaxo | Support et Renseignements</title>
        <link rel="canonical" href="https://formaxo.com/contact" />
        <meta name="description" content="Besoin d'aide ou d'information ? Contactez l'équipe Formaxo. Support réactif, assistance technique, renseignements commerciaux." />
        <meta property="og:title" content="Contact — Formaxo | Support et Renseignements" />
        <meta property="og:description" content="Une question, un projet, une collaboration ? Contactez l'équipe Formaxo." />
        <meta property="og:url" content="https://formaxo.com/contact" />
        <meta property="og:image" content="/logo.jpeg" />
        <meta property="og:site_name" content="Formaxo" />
        <meta property="og:type" content="website" />
        <meta name="twitter:title" content="Contact — Formaxo | Support et Renseignements" />
        <meta name="twitter:description" content="Une question, un projet, une collaboration ? Contactez l'équipe Formaxo." />
    </Head>

    <div class="min-h-screen bg-[#020617] text-slate-100 selection:bg-indigo-500/40">
        <PublicNavBar />

        <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
            <div class="absolute inset-0 bg-gradient-to-b from-indigo-500/5 via-transparent to-transparent"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-6 w-full py-20">
                <div class="text-center mb-16">
                    <div class="flex items-center justify-center gap-2 mb-4">
                        <Star v-for="i in 5" :key="i" class="w-4 h-4 fill-yellow-500 text-yellow-500" />
                        <span class="text-yellow-500 text-sm font-bold ml-1">4.9/5</span>
                    </div>
                    <h1 class="text-2xl md:text-4xl font-black tracking-tight mb-4">
                        Une question ?<br />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">On est là.</span>
                    </h1>
                    <p class="max-w-2xl mx-auto text-slate-400 text-base leading-relaxed">
                        Que ce soit pour un renseignement, un problème technique, ou simplement pour dire bonjour.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-5xl mx-auto mb-16">
                    <div class="bg-[#0f172a] border border-slate-800 rounded-2xl p-8">
                        <h3 class="text-xs font-black uppercase tracking-widest mb-6">Envoyez-nous un message</h3>

                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2 mb-2 block">Nom</label>
                                <input v-model="form.name" type="text" placeholder="Votre nom"
                                    class="w-full bg-[#020617] border border-slate-700 rounded-xl px-5 py-4 text-white text-sm placeholder:text-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all"
                                    :class="{ 'border-red-500': form.errors.name }" />
                                <p v-if="form.errors.name" class="text-red-400 text-xs font-bold mt-1 ml-2">{{ form.errors.name }}</p>
                            </div>

                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2 mb-2 block">Email</label>
                                <input v-model="form.email" type="email" placeholder="votre@email.com"
                                    class="w-full bg-[#020617] border border-slate-700 rounded-xl px-5 py-4 text-white text-sm placeholder:text-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all"
                                    :class="{ 'border-red-500': form.errors.email }" />
                                <p v-if="form.errors.email" class="text-red-400 text-xs font-bold mt-1 ml-2">{{ form.errors.email }}</p>
                            </div>

                            <div>
                                <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2 mb-2 block">Message</label>
                                <textarea v-model="form.message" rows="5" placeholder="Votre message..."
                                    class="w-full bg-[#020617] border border-slate-700 rounded-xl px-5 py-4 text-white text-sm placeholder:text-slate-600 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all resize-none"
                                    :class="{ 'border-red-500': form.errors.message }"></textarea>
                                <p v-if="form.errors.message" class="text-red-400 text-xs font-bold mt-1 ml-2">{{ form.errors.message }}</p>
                            </div>

                            <button type="submit" :disabled="form.processing"
                                class="w-full py-5 bg-indigo-600 hover:bg-indigo-500 disabled:opacity-50 rounded-2xl font-black uppercase tracking-widest text-white text-xs transition-all flex items-center justify-center gap-3">
                                <Send v-if="!form.wasSuccessful" class="w-4 h-4" />
                                <CheckCircle v-else class="w-4 h-4 text-green-300" />
                                {{ form.wasSuccessful ? 'Message envoyé !' : form.processing ? 'Envoi...' : 'Envoyer le message' }}
                            </button>
                        </form>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-[#0f172a] border border-slate-800 rounded-xl p-6 group hover:border-indigo-500/30 transition-all duration-500">
                            <div class="w-12 h-12 bg-indigo-600/10 rounded-xl flex items-center justify-center mb-4">
                                <Mail class="w-5 h-5 text-indigo-400" />
                            </div>
                            <h3 class="text-sm font-black uppercase tracking-widest mb-2">Email</h3>
                            <a href="mailto:contact@formaxo.com" class="text-slate-400 hover:text-indigo-400 transition-colors font-medium">contact@formaxo.com</a>
                        </div>

                        <div class="bg-gradient-to-br from-indigo-600/10 via-indigo-600/5 to-[#0f172a] border border-indigo-500/20 rounded-xl p-6 group hover:border-indigo-400/40 transition-all duration-500 relative overflow-hidden">
                            <div class="relative z-10">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                                        <MessageSquare class="w-5 h-5 text-white" />
                                    </div>
                                    <span class="text-[9px] font-black uppercase tracking-[0.25em] text-indigo-400 bg-indigo-500/10 px-3 py-1 rounded-full border border-indigo-500/20">Support prioritaire</span>
                                </div>
                                <h3 class="text-sm font-black uppercase tracking-widest mb-2 text-white">Telegram</h3>
                                <p class="text-xs text-slate-400 mb-4 leading-relaxed">Réponse instantanée, assistance dédiée.</p>
                                <a href="https://t.me/nathascott" target="_blank"
                                    class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-black uppercase tracking-widest px-5 py-3 rounded-xl transition-all shadow-lg shadow-indigo-500/20 active:scale-95">
                                    <MessageSquare class="w-3 h-3" /> @nathascott
                                </a>
                            </div>
                        </div>

                        <div class="bg-[#0f172a] border border-slate-800 rounded-xl p-6 group hover:border-indigo-500/30 transition-all duration-500">
                            <div class="w-12 h-12 bg-indigo-600/10 rounded-xl flex items-center justify-center mb-4">
                                <Mail class="w-5 h-5 text-indigo-400" />
                            </div>
                            <h3 class="text-sm font-black uppercase tracking-widest mb-2">Localisation</h3>
                            <p class="text-slate-400 font-medium">Disponible en ligne,<br />partout dans le monde.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <PublicFooter />
    </div>
</template>
