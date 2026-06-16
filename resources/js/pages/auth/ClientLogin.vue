<script setup lang="ts">
import { useForm, Head, Link } from '@inertiajs/vue3';
import { Mail, Lock, LogIn, ArrowRight, ShieldCheck } from 'lucide-vue-next';

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/Client/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>

    <Head>
        <title>Connexion Membre — Formaxo | Espace Formation Premium</title>
        <meta name="description" content="Accédez à votre espace membre Formaxo — Connectez-vous pour retrouver vos formations premium, votre suivi personnalisé et votre contenu exclusif. Espace sécurisé réservé aux membres." />
        <meta property="og:title" content="Connexion Membre — Formaxo | Espace Formation Premium" />
        <meta property="og:description" content="Connectez-vous à votre espace membre Formaxo et accédez à vos formations premium, votre suivi et votre contenu exclusif." />
        <meta property="og:image" content="/logo.jpeg" />
        <meta name="twitter:title" content="Connexion Membre — Formaxo | Espace Formation Premium" />
        <meta name="twitter:description" content="Connectez-vous à votre espace membre Formaxo et accédez à vos formations premium, votre suivi et votre contenu exclusif." />
    </Head>
    <div class="min-h-screen bg-[#020617] flex items-center justify-center p-6 relative overflow-hidden">

        <div class="absolute top-[-10%] right-[-10%] w-[500px] h-[500px] bg-indigo-600/10 blur-[120px] rounded-full">
        </div>
        <div class="absolute bottom-[-10%] left-[-10%] w-[500px] h-[500px] bg-purple-600/10 blur-[120px] rounded-full">
        </div>

        <div class="w-full max-w-md relative z-10">
            <div class="text-center mb-10">
                <Link href="/" class="inline-block mb-6 group">
                    <div
                        class="w-14 h-14 bg-white text-black rounded-2xl flex items-center justify-center font-black text-2xl italic shadow-2xl group-hover:bg-indigo-600 group-hover:text-white transition-all duration-500">
                        F
                    </div>
                </Link>
                <h1 class="text-xl md:text-2xl font-black uppercase tracking-tighter text-white leading-none">
                    Bon retour parmi <br /> <span class="text-indigo-500">l'élite.</span>
                </h1>
            </div>

            <form @submit.prevent="submit"
                class="bg-[#0f172a]/50 backdrop-blur-xl p-4 rounded-xl border border-slate-800 shadow-2xl space-y-6">

                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 ml-2">Identifiant
                        Email</label>
                    <div class="relative">
                        <Mail class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600" />
                        <input v-model="form.email" type="email" required placeholder="votre@email.com"
                            class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 pl-12 text-white outline-none focus:ring-2 focus:ring-indigo-500 transition-all border-none shadow-inner">
                    </div>
                    <p v-if="form.errors.email" class="text-red-500 text-xs font-bold mt-1 ml-2">{{ form.errors.email }}
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center ml-2">
                        <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-500">Mot de
                            passe</label>
                        <Link href="#"
                            class="text-[9px] font-black uppercase text-indigo-400 hover:text-white transition-colors">
                            Oublié ?</Link>
                    </div>
                    <div class="relative">
                        <Lock class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-600" />
                        <input v-model="form.password" type="password" required placeholder="••••••••"
                            class="w-full bg-[#020617] border-slate-800 rounded-2xl p-4 pl-12 text-white outline-none focus:ring-2 focus:ring-indigo-500 transition-all border-none shadow-inner">
                    </div>
                </div>

                <div class="flex items-center gap-3 ml-2">
                    <input type="checkbox" v-model="form.remember" id="remember"
                        class="w-4 h-4 rounded border-slate-800 bg-[#020617] text-indigo-600 focus:ring-indigo-500">
                    <label for="remember" class="text-xs font-bold text-slate-400 cursor-pointer">Se souvenir de
                        moi</label>
                </div>

                <button type="submit" :disabled="form.processing"
                    class="w-full group bg-white text-black py-5 rounded-2xl font-black uppercase tracking-[0.2em] text-xs hover:bg-indigo-600 hover:text-white transition-all duration-500 flex items-center justify-center gap-3 shadow-xl">
                    <span v-if="form.processing">Chargement...</span>
                    <template v-else>
                        Accéder à l'espace
                        <ArrowRight class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
                    </template>
                </button>

                <div class="pt-4 text-center">
                    <p class="text-slate-500 text-xs font-bold">
                        Pas encore membre ?
                        <Link href="/Client/register"
                            class="text-white hover:text-indigo-400 transition-colors ml-1 underline decoration-indigo-500/50 underline-offset-4">
                            Créer un compte
                        </Link>
                    </p>
                </div>
            </form>

            <div class="mt-8 flex items-center justify-center gap-2 opacity-30 text-slate-400">
                <ShieldCheck class="w-4 h-4" />
                <span class="text-[9px] font-black uppercase tracking-widest">Connexion sécurisée SSL</span>
            </div>
        </div>
    </div>
</template>