<script setup>
import { useForm } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';
import PlaylistForm from '@/Components/PlaylistForm.vue';

defineProps({
    tracks: Array,
});

const form = useForm({
    title: '',
    tracks: [],
});

const submit = () => form.post(route('playlists.store'));
</script>

<template>
    <MusicLayout title="Nouvelle playlist">
        <template #content>
            <h1 class="font-titre text-3xl sm:text-4xl">Nouvelle playlist</h1>

            <PlaylistForm
                v-model:form="form"
                :tracks="tracks"
                button="Créer la playlist"
                :cancel-url="route('playlists.index')"
                @submit="submit"
            />
        </template>
    </MusicLayout>
</template>
