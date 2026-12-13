<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
</script>

<template>
    <AppLayout title="Mon espace">
        <template #header>
            <h1 class="font-titre text-2xl">Bonjour {{ $page.props.auth.user.name }}</h1>
        </template>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-wrap gap-x-6">
            <Link :href="route('index')" class="inline-flex items-center min-h-11 font-bold text-argile-600 underline">
                Écouter les morceaux
            </Link>
            <Link :href="route('playlists.index')" class="inline-flex items-center min-h-11 font-bold text-argile-600 underline">
                Mes playlists
            </Link>
            <Link :href="route('api-keys.index')" class="inline-flex items-center min-h-11 font-bold text-argile-600 underline">
                Mes clés API
            </Link>
            <Link v-if="$page.props.isAdmin" :href="route('tracks.create')" class="inline-flex items-center min-h-11 font-bold text-argile-600 underline">
                Ajouter un morceau
            </Link>
        </div>
    </AppLayout>
</template>
