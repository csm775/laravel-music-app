<script setup>
import { computed, onUnmounted, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';
import DangerButton from '@/Components/DangerButton.vue';
import Player from '@/Components/Player.vue';
import SahelHero from '@/Components/SahelHero.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import Track from '@/Components/Track.vue';

const props = defineProps({
    tracks: {
        type: Array,
        required: true,
    },
});

/* Recherche */
const search = ref('');
const genre = ref('');

// Ignore les accents et les majuscules : « nene » trouve « Néné ».
const normalize = (text) => text.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase();

const genres = computed(() => [...new Set(props.tracks.map((track) => track.genre))].sort((a, b) => a.localeCompare(b, 'fr')));

const filteredTracks = computed(() => {
    const needle = normalize(search.value.trim());

    return props.tracks.filter((track) =>
        (!genre.value || track.genre === genre.value)
        && normalize(`${track.title} ${track.artist} ${track.genre} ${track.country}`).includes(needle),
    );
});

const resetFilters = () => {
    search.value = '';
    genre.value = '';
};

/* Lecture audio */
const audio = new Audio();
const currentTrack = ref(null);
const playing = ref(false);
const currentTime = ref(0);
const duration = ref(0);

const start = () => audio.play().catch(() => {
    playing.value = false;
});

const toggle = () => {
    // Rien à faire tant que le morceau n'est pas chargé.
    if (!audio.src) {
        return;
    }

    if (audio.paused) {
        start();
    } else {
        audio.pause();
    }
};

// Le fichier est chargé en entier : « php artisan serve » ne gère pas les
// requêtes partielles, sans quoi avancer dans le morceau le relance au début.
let audioUrl = null;

const unload = () => {
    audio.pause();

    if (audioUrl) {
        URL.revokeObjectURL(audioUrl);
        audioUrl = null;
    }
};

const play = async (track) => {
    if (currentTrack.value?.uuid === track.uuid) {
        toggle();

        return;
    }

    unload();
    audio.removeAttribute('src');
    currentTrack.value = track;
    currentTime.value = 0;
    duration.value = 0;

    const response = await fetch(`/storage/${track.audio}`).catch(() => null);
    const blob = response?.ok ? await response.blob() : null;

    // Un autre morceau a pu être choisi pendant le chargement.
    if (!blob || currentTrack.value?.uuid !== track.uuid) {
        return;
    }

    audioUrl = URL.createObjectURL(blob);
    audio.src = audioUrl;
    start();
};

const seek = (time) => {
    audio.currentTime = time;
};

// Passe au morceau suivant (1) ou précédent (-1) de la liste affichée.
const skip = (step) => {
    const list = filteredTracks.value.length ? filteredTracks.value : props.tracks;
    const index = list.findIndex((track) => track.uuid === currentTrack.value?.uuid);
    const next = index === -1 ? list[0] : list[(index + step + list.length) % list.length];

    if (next.uuid === currentTrack.value?.uuid) {
        seek(0);
        start();
    } else {
        play(next);
    }
};

audio.addEventListener('play', () => { playing.value = true; });
audio.addEventListener('pause', () => { playing.value = false; });
audio.addEventListener('timeupdate', () => { currentTime.value = audio.currentTime; });
audio.addEventListener('loadedmetadata', () => { duration.value = audio.duration; });
audio.addEventListener('ended', () => skip(1));

// Inertia ne recharge pas la page : sans cela, la musique continuerait ailleurs.
onUnmounted(() => {
    currentTrack.value = null;
    unload();
});

/* Suppression */
const trackToDelete = ref(null);
const deleting = ref(false);

const destroy = () => {
    const track = trackToDelete.value;

    if (currentTrack.value?.uuid === track.uuid) {
        currentTrack.value = null;
        unload();
    }

    deleting.value = true;

    router.delete(route('tracks.destroy', track), {
        preserveScroll: true,
        onFinish: () => {
            deleting.value = false;
            trackToDelete.value = null;
        },
    });
};
</script>

<template>
    <MusicLayout title="Morceaux">
        <template #hero>
            <SahelHero :playing="playing">
                <h1 class="font-titre text-4xl sm:text-6xl text-sable-100 max-w-[7ch] leading-none">
                    Sahel Sound
                </h1>
                <p class="mt-4 text-lg font-semibold text-sable-100">
                    {{ tracks.length }} {{ tracks.length > 1 ? 'morceaux' : 'morceau' }} à écouter
                </p>
            </SahelHero>
        </template>

        <template #content>
            <div v-if="tracks.length" class="flex flex-col gap-4 mb-8">
                <input
                    v-model="search"
                    type="search"
                    class="w-full sm:max-w-md h-12 rounded-md border-2 border-sable-800 bg-sable-50 placeholder-sable-600 focus:border-argile-500 focus:ring-argile-500"
                    placeholder="Titre, artiste, pays…"
                    aria-label="Rechercher un morceau"
                >
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filtrer par genre">
                    <button
                        v-for="item in ['', ...genres]"
                        :key="item"
                        type="button"
                        class="h-11 px-4 rounded-md font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-argile-500"
                        :class="genre === item ? 'bg-argile-600 text-white' : 'bg-sable-100 hover:bg-sable-50'"
                        :aria-pressed="genre === item"
                        @click="genre = item"
                    >
                        {{ item || 'Tous' }}
                    </button>
                </div>
            </div>

            <div v-if="filteredTracks.length" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 sm:gap-x-6 gap-y-8">
                <Track
                    v-for="track in filteredTracks"
                    :key="track.uuid"
                    :track="track"
                    :active="currentTrack?.uuid === track.uuid"
                    :playing="playing"
                    @play="play"
                    @delete="trackToDelete = $event"
                />
            </div>

            <div v-else-if="tracks.length" class="py-12 text-lg">
                <p>Aucun morceau ne correspond à cette recherche.</p>
                <button type="button" class="mt-2 min-h-11 font-bold text-argile-600 underline" @click="resetFilters">
                    Afficher tous les morceaux
                </button>
            </div>

            <p v-else class="py-12 text-lg">Aucun morceau pour le moment.</p>

            <ConfirmationModal :show="trackToDelete !== null" max-width="lg" @close="trackToDelete = null">
                <template #title>Supprimer ce morceau ?</template>
                <template #content>
                    « {{ trackToDelete?.title }} » sera supprimé avec sa pochette et son fichier audio. Cette action est définitive.
                </template>
                <template #footer>
                    <SecondaryButton @click="trackToDelete = null">Annuler</SecondaryButton>
                    <DangerButton class="ms-3" :disabled="deleting" @click="destroy">Supprimer</DangerButton>
                </template>
            </ConfirmationModal>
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
