<script setup>
import { Link, router } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';
import Player from '@/Components/Player.vue';
import { useAudio } from '@/useAudio';

const props = defineProps({
    playlist: Object,
});

// Ajoute 1 au nombre d'écoutes du morceau dans cette playlist
const countPlay = (track) => {
    router.post(route('playlists.play', [props.playlist, track]), {}, {
        preserveScroll: true,
        preserveState: true,
    });
};

const { currentTrack, playing, currentTime, duration, play, toggle, seek, skip } = useAudio(
    () => props.playlist.tracks,
    countPlay,
);

const destroy = () => {
    if (confirm('Supprimer cette playlist ?')) {
        router.delete(route('playlists.destroy', props.playlist));
    }
};
</script>

<template>
    <MusicLayout :title="playlist.title">
        <template #content>
            <Link :href="route('playlists.index')" class="font-semibold underline">Mes playlists</Link>

            <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
                <h1 class="font-titre text-3xl sm:text-4xl min-w-0 break-words">{{ playlist.title }}</h1>
                <div class="flex items-center gap-4">
                    <Link :href="route('playlists.edit', playlist)" class="inline-flex items-center min-h-11 font-semibold underline">Modifier</Link>
                    <button type="button" class="min-h-11 font-semibold text-argile-700 underline" @click="destroy">Supprimer</button>
                </div>
            </div>

            <ul v-if="playlist.tracks.length" class="mt-6 bg-white rounded-lg overflow-hidden">
                <li v-for="track in playlist.tracks" :key="track.uuid">
                    <button
                        type="button"
                        class="flex items-center gap-4 w-full p-3 text-left hover:bg-sable-100"
                        :class="{ 'bg-sable-100': currentTrack?.uuid === track.uuid }"
                        @click="play(track)"
                    >
                        <img :src="`/storage/${track.image}`" alt="" class="size-14 rounded object-cover">
                        <span class="min-w-0 flex-1">
                            <span class="block font-bold break-words">{{ track.title }}</span>
                            <span class="block text-sm break-words">{{ track.artist }}</span>
                        </span>
                        <span class="text-sm text-sable-700">{{ track.pivot.play_count }} {{ track.pivot.play_count > 1 ? 'écoutes' : 'écoute' }}</span>
                    </button>
                </li>
            </ul>

            <p v-else class="py-12 text-lg">Cette playlist est vide.</p>
        </template>

        <template #player>
            <Player
                v-if="currentTrack"
                :track="currentTrack"
                :playing="playing"
                :current-time="currentTime"
                :duration="duration"
                @toggle="toggle"
                @previous="skip(-1)"
                @next="skip(1)"
                @seek="seek"
            />
        </template>
    </MusicLayout>
</template>
