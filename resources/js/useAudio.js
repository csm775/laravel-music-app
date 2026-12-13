import { onUnmounted, ref } from 'vue';

// Lecteur utilisé par la page des morceaux et par les playlists.
// getTracks renvoie la liste en cours, onPlay est appelé quand un nouveau morceau démarre.
export function useAudio(getTracks, onPlay = () => {}) {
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
        onPlay(track);
    };

    const seek = (time) => {
        audio.currentTime = time;
    };

    // Passe au morceau suivant (1) ou précédent (-1) de la liste affichée.
    const skip = (step) => {
        const list = getTracks();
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
    const stop = () => {
        currentTrack.value = null;
        unload();
    };

    onUnmounted(stop);

    return { currentTrack, playing, currentTime, duration, play, toggle, seek, skip, stop };
}
