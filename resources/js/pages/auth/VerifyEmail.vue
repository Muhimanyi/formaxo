<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

defineProps<{
    status?: string;
}>();
</script>

<template>
    <AuthLayout
        title="Verify email"
        description="Please verify your email address by clicking on the link we just emailed to you."
    >
        <Head>
            <title>Vérification d'email — Formaxo | Activation de Compte</title>
            <meta name="description" content="Vérifiez votre adresse email pour activer votre compte Formaxo. Confirmez votre identité et accédez à toutes les fonctionnalités de la plateforme e-learning." />
            <meta property="og:title" content="Vérification d'email — Formaxo | Activation de Compte" />
            <meta property="og:description" content="Vérifiez votre adresse email pour activer votre compte Formaxo." />
            <meta property="og:image" content="/logo.jpeg" />
            <meta name="twitter:title" content="Vérification d'email — Formaxo | Activation de Compte" />
            <meta name="twitter:description" content="Vérifiez votre adresse email pour activer votre compte Formaxo." />
        </Head>

        <div
            v-if="status === 'verification-link-sent'"
            class="mb-4 text-center text-sm font-medium text-green-600"
        >
            A new verification link has been sent to the email address you
            provided during registration.
        </div>

        <Form
            v-bind="send.form()"
            class="space-y-6 text-center"
            v-slot="{ processing }"
        >
            <Button :disabled="processing" variant="secondary">
                <Spinner v-if="processing" />
                Resend verification email
            </Button>

            <TextLink
                :href="logout()"
                as="button"
                class="mx-auto block text-sm"
            >
                Log out
            </TextLink>
        </Form>
    </AuthLayout>
</template>
