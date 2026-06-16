<script setup lang="ts">
import { useForm, Head, Link } from '@inertiajs/vue3';
import { User, Mail, Lock, Phone, Send, ArrowRight } from 'lucide-vue-next';

const form = useForm({
    full_name: '',
    email: '',
    password: '',
    password_confirmation: '',
    whatsapp: '',
    telegram_username: '',
});

const submit = () => {
    form.post('/Client/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>

    <Head>
        <title>Inscription — Rejoindre Formaxo | Formation Premium en Ligne</title>
        <meta name="description" content="Créez votre compte Formaxo et rejoignez l'élite de la formation en ligne. Accès illimité aux meilleurs cours premium, coaching expert et ressources exclusives. Commencez votre transformation dès maintenant." />
        <meta property="og:title" content="Inscription — Rejoindre Formaxo | Formation Premium en Ligne" />
        <meta property="og:description" content="Créez votre compte Formaxo et rejoignez l'élite de la formation en ligne. Accès illimité aux meilleurs cours premium." />
        <meta property="og:image" content="/logo.jpeg" />
        <meta name="twitter:title" content="Inscription — Rejoindre Formaxo | Formation Premium en Ligne" />
        <meta name="twitter:description" content="Créez votre compte Formaxo et rejoignez l'élite de la formation en ligne. Accès illimité aux meilleurs cours premium." />
    </Head>
    <div
        class="min-h-screen bg-[#020617] flex items-center justify-center p-6 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-indigo-500/10 via-transparent to-transparent">

        <div class="w-full max-w-xl">
            <div class="text-center mb-10">
                <Link href="/" class="inline-block mb-6">
                    <div
                        class="w-12 h-12 bg-indigo-600 rounded-2xl flex items-center justify-center font-black text-2xl italic text-white shadow-xl shadow-indigo-500/20">
                        F</div>
                </Link>
                <h1 class="text-xl md:text-2xl font-black uppercase tracking-tighter text-white">Créer votre compte <span
                        class="text-indigo-500">Elite</span></h1>
                <p class="text-slate-500 mt-2 text-sm font-medium">Rejoignez la communauté Formaxo dès aujourd'hui.</p>
            </div>

            <form @submit.prevent="submit"
                class="space-y-5 bg-[#0f172a] p-4 rounded-xl border border-slate-800 shadow-2xl">

                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Nom
                        Complet</label>
                    <div class="relative">
                        <User class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600" />
                        <input v-model="form.full_name" type="text" placeholder="Jean Dupont"
                            class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 pl-12 text-white outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Email
                        Professionnel</label>
                    <div class="relative">
                        <Mail class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600" />
                        <input v-model="form.email" type="email" placeholder="jean@exemple.com"
                            class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 pl-12 text-white outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label
                            class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">WhatsApp</label>
                        <div class="relative">
                            <Phone class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-600" />
                            <input v-model="form.whatsapp" type="text" placeholder="+33..."
                                class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 pl-12 text-white outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label
                            class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Telegram</label>
                        <div class="relative">
                            <Send class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-600" />
                            <input v-model="form.telegram_username" type="text" placeholder="@username"
                                class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 pl-12 text-white outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Mot de
                            passe</label>
                        <div class="relative">
                            <Lock class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-600" />
                            <input v-model="form.password" type="password"
                                class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 pl-12 text-white outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label
                            class="text-[10px] font-black uppercase tracking-widest text-slate-500 ml-2">Confirmation</label>
                        <div class="relative">
                            <Lock class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-600" />
                            <input v-model="form.password_confirmation" type="password"
                                class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 pl-12 text-white outline-none focus:ring-2 focus:ring-indigo-500 transition-all">
                        </div>
                    </div>
                </div>

                <button type="submit" :disabled="form.processing"
                    class="w-full bg-indigo-600 py-5 rounded-2xl font-black uppercase tracking-[0.2em] text-sm hover:bg-indigo-500 hover:scale-[1.02] transition-all shadow-xl shadow-indigo-500/20 flex items-center justify-center gap-3">
                    Devenir membre
                    <ArrowRight class="w-5 h-5" />
                </button>

                <p class="text-center text-slate-500 text-xs font-bold mt-6">
                    Déjà inscrit ? <Link href="/login" class="text-indigo-400 hover:underline">Se connecter</Link>
                </p>
            </form>
        </div>
    </div>
</template>