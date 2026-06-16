<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import Heading from '@/components/Heading.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { edit } from '@/routes/appearance';
import { type BreadcrumbItem } from '@/types';

const breadcrumbItems: BreadcrumbItem[] = [
    {
        title: 'Appearance settings',
        href: edit().url,
    },
];
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbItems">
        <Head>
            <title>Personnalisation de l'apparence — Formaxo</title>
            <meta name="description" content="Personnalisez l'apparence de votre interface d'administration Formaxo. Basculez entre le mode clair et sombre selon vos préférences visuelles." />
            <meta property="og:title" content="Personnalisation de l'apparence — Formaxo" />
            <meta property="og:description" content="Personnalisez l'apparence de votre interface d'administration Formaxo." />
            <meta property="og:image" content="/logo.jpeg" />
            <meta name="twitter:title" content="Personnalisation de l'apparence — Formaxo" />
            <meta name="twitter:description" content="Personnalisez l'apparence de votre interface d'administration Formaxo." />
        </Head>

        <h1 class="sr-only">Appearance Settings</h1>

        <SettingsLayout>
            <div class="space-y-6">
                <Heading
                    variant="small"
                    title="Appearance settings"
                    description="Update your account's appearance settings"
                />
                <AppearanceTabs />
            </div>
        </SettingsLayout>
    </AppLayout>
</template>
