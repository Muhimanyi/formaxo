<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { MessageSquare, Mail } from 'lucide-vue-next';
</script>

<template>
    <footer class="border-t border-white/5 bg-[#020617]">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                <div>
                    <Link href="/" class="flex items-center gap-3 mb-6">
                        <img src="/logo.jpeg" class="h-14 rounded" alt="Formaxo">
                    </Link>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-sm">
                        Des formations haut de gamme à petit prix. Le savoir de qualité ne devrait pas être un luxe. Chez nous, vous progressez sans exploser votre budget.
                    </p>
                </div>

                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-white mb-6">Liens rapides</h4>
                    <ul class="space-y-4">
                        <li>
                            <Link href="/" class="text-slate-400 hover:text-white text-sm font-medium transition-colors">Accueil</Link>
                        </li>
                        <li>
                            <Link href="/formations" class="text-slate-400 hover:text-white text-sm font-medium transition-colors">Nos formations</Link>
                        </li>
                        <li>
                            <Link href="/vip" class="text-slate-400 hover:text-white text-sm font-medium transition-colors">Offre VIP</Link>
                        </li>
                        <li>
                            <Link href="/contact" class="text-slate-400 hover:text-white text-sm font-medium transition-colors">Contact</Link>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-white mb-6">Contact</h4>
                    <ul class="space-y-4">
                        <li>
                            <a href="mailto:contact@formaxo.com" class="flex items-center gap-3 text-slate-400 hover:text-white text-sm font-medium transition-colors">
                                <Mail class="w-4 h-4 text-indigo-500" />
                                contact@formaxo.com
                            </a>
                        </li>
                        <li>
                            <a href="https://t.me/nathascott" target="_blank" class="flex items-center gap-3 text-slate-400 hover:text-white text-sm font-medium transition-colors">
                                <MessageSquare class="w-4 h-4 text-indigo-500" />
                                Groupe Telegram
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/5 pt-8 text-center">
                <p class="text-slate-600 text-xs font-medium">
                    &copy; {{ new Date().getFullYear() }} {{ $page.props.name || 'Formaxo' }} | Tous Droits Réservés
                </p>
            </div>
        </div>
    </footer>
</template>
