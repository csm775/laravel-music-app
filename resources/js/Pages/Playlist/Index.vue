<script setup>
import { Link } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';

defineProps({
    playlists: Array,
});
</script>

<template>
    <MusicLayout title="Mes playlists">
        <template #content>
            <div class="flex flex-wrap items-center justify-between gap-4">
                <h1 class="font-titre text-3xl sm:text-4xl">Mes playlists</h1>
                <Link :href="route('playlists.create')" class="inline-flex items-center h-11 px-4 rounded-md bg-argile-600 text-white font-semibold hover:bg-argile-700">
                    Nouvelle playlist
                </Link>
            </div>

            <div v-if="playlists.length" class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <Link
                    v-for="playlist in playlists"
                    :key="playlist.slug"
                    :href="route('playlists.show', playlist)"
                    class="block min-w-0 bg-white rounded-lg p-5 hover:bg-sable-50"
                >
                    <h2 class="font-bold text-lg break-words">{{ playlist.title }}</h2>
                    <p class="text-sable-700">{{ playlist.tracks_count }} {{ playlist.tracks_count > 1 ? 'morceaux' : 'morceau' }}</p>
                </Link>
            </div>

            <p v-else class="py-12 text-lg">Tu n'as pas encore de playlist.</p>
        </template>
    </MusicLayout>
</template>
