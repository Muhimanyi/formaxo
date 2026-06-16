<script setup lang="ts">
import { ref, onMounted, nextTick } from 'vue';
import { AlertCircle, CheckCircle2, Loader, Send, Phone } from 'lucide-vue-next';

const props = defineProps<{
    formationId?: number;
    planId?: number;
    price: number;
    title: string;
    mode: 'formation' | 'plan';
    contact?: string;
}>();

const emit = defineEmits<{
    success: [];
    error: [message: string];
}>();

const sdkLoaded = ref(false);
const sdkError = ref(false);
const processing = ref(false);
const message = ref<{ type: 'success' | 'error'; text: string } | null>(null);

let paypalInstance: any = null;

function loadPayPalSDK(): Promise<void> {
    return new Promise((resolve, reject) => {
        if ((window as any).paypal) {
            paypalInstance = (window as any).paypal;
            resolve();
            return;
        }

        const script = document.createElement('script');
        const clientId = import.meta.env.VITE_PAYPAL_CLIENT_ID;
        if (!clientId) {
            sdkError.value = true;
            reject(new Error('VITE_PAYPAL_CLIENT_ID is not set'));
            return;
        }
        script.src = `https://www.paypal.com/sdk/js?client-id=${clientId}&currency=EUR`;
        script.async = true;
        script.onload = () => {
            paypalInstance = (window as any).paypal;
            resolve();
        };
        script.onerror = () => {
            sdkError.value = true;
            reject(new Error('Failed to load PayPal SDK'));
        };
        document.head.appendChild(script);
    });
}

async function renderButtons() {
    if (!paypalInstance) return;

    const container = document.getElementById('paypal-button-container');
    if (!container) return;

    try {
        await paypalInstance.Buttons({
            style: {
                shape: 'rect',
                color: 'gold',
                layout: 'vertical',
                label: 'paypal',
            },

            createOrder: async () => {
                processing.value = true;
                message.value = null;

                const endpoint = props.mode === 'plan'
                    ? `/paypal/create-plan-order?plan_id=${props.planId}`
                    : `/paypal/create-order?formation_id=${props.formationId}`;

                const response = await fetch(endpoint, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Erreur lors de la création de la commande.');
                }

                return data.id;
            },

            onApprove: async (data: any) => {
                message.value = { type: 'success', text: 'Paiement confirmé ! Activation en cours...' };

                const endpoint = props.mode === 'plan'
                    ? '/paypal/capture-plan-order'
                    : '/paypal/capture-order';

                const body: any = { order_id: data.orderID };
                if (props.contact) {
                    body.contact = props.contact;
                }

                const formData2 = new URLSearchParams();
                for (const [key, val] of Object.entries(body)) {
                    formData2.set(key, String(val));
                }

                const response = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                    },
                    body: formData2,
                });

                const result = await response.json();

                if (!response.ok) {
                    message.value = { type: 'error', text: result.error || 'Échec de l\'activation.' };
                    emit('error', result.error);
                    return;
                }

                message.value = { type: 'success', text: result.message || 'Débloqué avec succès !' };
                emit('success');
            },

            onCancel: () => {
                processing.value = false;
                message.value = { type: 'error', text: 'Paiement annulé.' };
            },

            onError: (err: any) => {
                processing.value = false;
                message.value = { type: 'error', text: 'Une erreur est survenue avec PayPal.' };
                emit('error', err?.message || 'PayPal error');
            },
        }).render('#paypal-button-container');
    } catch (err) {
        sdkError.value = true;
    } finally {
        processing.value = false;
    }
}

onMounted(async () => {
    try {
        await loadPayPalSDK();
        sdkLoaded.value = true;
        await nextTick();
        await renderButtons();
    } catch (err) {
        console.error('PayPal init error:', err);
        sdkError.value = true;
    }
});
</script>

<template>
    <div class="space-y-4">
        <div v-if="sdkError" class="p-6 bg-red-500/10 border border-red-500/20 rounded-xl text-center">
            <AlertCircle class="w-8 h-8 text-red-500 mx-auto mb-2" />
            <p class="text-red-400 text-sm font-bold uppercase tracking-widest">
                PayPal indisponible
            </p>
            <p class="text-slate-500 text-xs mt-1">Vérifie ta connexion ou réessaie plus tard.</p>
        </div>

        <div v-else-if="!sdkLoaded" class="flex items-center justify-center gap-3 p-6">
            <Loader class="w-5 h-5 animate-spin text-indigo-400" />
            <span class="text-slate-500 text-xs font-bold uppercase tracking-widest">Chargement de PayPal...</span>
        </div>

        <div v-else class="min-h-[60px]" id="paypal-button-container"></div>

        <Transition name="fade">
            <div v-if="message"
                :class="message.type === 'success' ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 'bg-red-500/10 border-red-500/20 text-red-400'"
                class="p-4 rounded-xl border text-center text-xs font-bold uppercase tracking-widest flex items-center justify-center gap-2">
                <CheckCircle2 v-if="message.type === 'success'" class="w-4 h-4" />
                <AlertCircle v-else class="w-4 h-4" />
                {{ message.text }}
            </div>
        </Transition>
    </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>
