<script setup>
import { useForm } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';
import PlaylistForm from '@/Components/PlaylistForm.vue';

const props = defineProps({
    playlist: Object,
    tracks: Array,
});

const form = useForm({
    title: props.playlist.title,
    tracks: props.playlist.tracks.map((track) => track.uuid),
});

const submit = () => form.put(route('playlists.update', props.playlist));
</script>

<template>
    <MusicLayout title="Modifier la playlist">
        <template #content>
            <h1 class="font-titre text-3xl sm:text-4xl">Modifier la playlist</h1>

            <PlaylistForm
                v-model:form="form"
                :tracks="tracks"
                button="Enregistrer"
                :cancel-url="route('playlists.show', playlist)"
                @submit="submit"
            />
        </template>
    </MusicLayout>
</template>
