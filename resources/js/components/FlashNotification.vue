<script setup lang="ts">
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { CheckCircle, AlertCircle, X } from 'lucide-vue-next';

const page = usePage();

const visible = ref(false);
const type = ref<'success' | 'error'>('success');
const text = ref('');

let timeout: ReturnType<typeof setTimeout> | null = null;

watch(
    () => [page.props.flash?.message, page.props.flash?.error],
    ([message, error]) => {
        if (message) {
            show('success', message as string);
        } else if (error) {
            show('error', error as string);
        }
    },
);

function show(t: 'success' | 'error', msg: string) {
    if (timeout) clearTimeout(timeout);
    type.value = t;
    text.value = msg;
    visible.value = true;
    timeout = setTimeout(() => {
        visible.value = false;
    }, 4000);
}

function dismiss() {
    visible.value = false;
    if (timeout) clearTimeout(timeout);
}
</script>

<template>
    <Transition name="notif">
        <div v-if="visible"
            class="fixed top-24 right-6 z-[200] max-w-sm w-full pointer-events-auto"
            :class="type === 'success' ? 'bg-emerald-600' : 'bg-red-600'"
            style="background: type === 'success' ? 'linear-gradient(135deg, #059669, #10b981)' : 'linear-gradient(135deg, #dc2626, #ef4444)'">
            <div class="flex items-start gap-3 p-4 rounded-xl shadow-2xl shadow-black/30">
                <CheckCircle v-if="type === 'success'" class="w-5 h-5 text-white shrink-0 mt-0.5" />
                <AlertCircle v-else class="w-5 h-5 text-white shrink-0 mt-0.5" />
                <p class="text-white text-sm font-bold flex-1">{{ text }}</p>
                <button @click="dismiss" class="text-white/60 hover:text-white transition-colors">
                    <X class="w-4 h-4" />
                </button>
            </div>
        </div>
    </Transition>
</template>

<style scoped>
.notif-enter-active {
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.notif-leave-active {
    transition: all 0.3s ease-in;
}
.notif-enter-from {
    opacity: 0;
    transform: translateX(40px) scale(0.95);
}
.notif-leave-to {
    opacity: 0;
    transform: translateX(40px) scale(0.95);
}
</style>
