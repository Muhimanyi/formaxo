<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import AuthLayout from '@/layouts/AuthLayout.vue';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineProps<{
    status?: string;
}>();
</script>

<template>
    <AuthLayout
        title="Forgot password"
        description="Enter your email to receive a password reset link"
    >
        <Head>
            <title>Mot de passe oublié — Formaxo | Réinitialisation Sécurisée</title>
            <meta name="description" content="Mot de passe oublié ? Réinitialisez votre mot de passe Formaxo en toute sécurité. Recevez un lien de réinitialisation par email et retrouvez l'accès à votre compte." />
            <meta property="og:title" content="Mot de passe oublié — Formaxo | Réinitialisation Sécurisée" />
            <meta property="og:description" content="Mot de passe oublié ? Réinitialisez votre mot de passe Formaxo en toute sécurité." />
            <meta property="og:image" content="/logo.jpeg" />
            <meta name="twitter:title" content="Mot de passe oublié — Formaxo | Réinitialisation Sécurisée" />
            <meta name="twitter:description" content="Mot de passe oublié ? Réinitialisez votre mot de passe Formaxo en toute sécurité." />
        </Head>

        <div
            v-if="status"
            class="mb-4 text-center text-sm font-medium text-green-600"
        >
            {{ status }}
        </div>

        <div class="space-y-6">
            <Form v-bind="email.form()" v-slot="{ errors, processing }">
                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        autocomplete="off"
                        autofocus
                        placeholder="email@example.com"
                    />
                    <InputError :message="errors.email" />
                </div>

                <div class="my-6 flex items-center justify-start">
                    <Button
                        class="w-full"
                        :disabled="processing"
                        data-test="email-password-reset-link-button"
                    >
                        <Spinner v-if="processing" />
                        Email password reset link
                    </Button>
                </div>
            </Form>

            <div class="space-x-1 text-center text-sm text-muted-foreground">
                <span>Or, return to</span>
                <TextLink :href="login()">log in</TextLink>
            </div>
        </div>
    </AuthLayout>
</template>
