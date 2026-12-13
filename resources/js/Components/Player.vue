<script setup>
defineProps({
    track: {
        type: Object,
        required: true,
    },
    playing: Boolean,
    currentTime: Number,
    duration: Number,
});

const emit = defineEmits(['toggle', 'previous', 'next', 'seek']);

const formatTime = (seconds) => {
    const total = Math.floor(seconds || 0);

    return `${Math.floor(total / 60)}:${String(total % 60).padStart(2, '0')}`;
};

const buttonClass = 'flex items-center justify-center size-11 rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-ocre';
</script>

<template>
    <section class="sticky bottom-0 z-10 bg-sable-900 text-sable-100" aria-label="Lecteur audio">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center gap-x-6 gap-y-1">
            <div class="flex items-center gap-3 min-w-0 flex-1 sm:flex-none sm:w-64">
                <img :src="`/storage/${track.image}`" alt="" class="size-12 rounded object-cover">
                <div class="min-w-0">
                    <p class="font-bold truncate">{{ track.title }}</p>
                    <p class="text-sm text-sable-300 truncate">{{ track.artist }}</p>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button type="button" :class="[buttonClass, 'hover:bg-sable-800']" aria-label="Morceau précédent" @click="emit('previous')">
                    <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 5h3v14H6zM20 5v14L10 12z" /></svg>
                </button>
                <button type="button" :class="[buttonClass, 'bg-ocre text-sable-950 hover:bg-sable-100']" :aria-label="playing ? 'Pause' : 'Lecture'" @click="emit('toggle')">
                    <svg class="size-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path v-if="playing" d="M6 5h4v14H6zM14 5h4v14h-4z" />
                        <path v-else d="M8 5v14l11-7z" />
                    </svg>
                </button>
                <button type="button" :class="[buttonClass, 'hover:bg-sable-800']" aria-label="Morceau suivant" @click="emit('next')">
                    <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M15 5h3v14h-3zM4 5v14l10-7z" /></svg>
                </button>
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto sm:flex-1 text-sm tabular-nums">
                <span>{{ formatTime(currentTime) }}</span>
                <input
                    type="range"
                    min="0"
                    step="0.1"
                    :max="duration || 0"
                    :value="currentTime"
                    class="flex-1 min-w-0 h-6 accent-ocre cursor-pointer"
                    aria-label="Position dans le morceau"
                    @input="emit('seek', Number($event.target.value))"
                >
                <span>{{ formatTime(duration) }}</span>
            </div>
        </div>
    </section>
</template>
