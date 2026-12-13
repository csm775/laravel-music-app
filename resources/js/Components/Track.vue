<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    track: {
        type: Object,
        required: true,
    },
    active: Boolean,
    playing: Boolean,
});

const emit = defineEmits(['play', 'delete']);
</script>

<template>
    <article class="group cursor-pointer" @click="emit('play', track)">
        <!-- Le clic du bouton remonte jusqu'à l'article, qui lance la lecture. -->
        <button
            type="button"
            class="relative block w-full aspect-square overflow-hidden rounded-lg focus:outline-none focus-visible:ring-4 focus-visible:ring-argile-500"
            :class="{ 'ring-4 ring-argile-500': active }"
            :aria-label="`${active && playing ? 'Mettre en pause' : 'Écouter'} ${track.title}`"
        >
            <img :src="`/storage/${track.image}`" alt="" class="size-full object-cover" loading="lazy">
            <span class="absolute bottom-3 right-3 flex items-center justify-center size-12 rounded-full bg-sable-900 text-ocre transition-transform group-hover:scale-110">
                <svg class="size-6" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path v-if="active && playing" d="M6 5h4v14H6zM14 5h4v14h-4z" />
                    <path v-else d="M8 5v14l11-7z" />
                </svg>
            </span>
        </button>

        <div class="mt-3 flex flex-wrap items-start justify-between gap-x-2">
            <div class="min-w-0">
                <h2 class="font-bold text-lg leading-tight break-words">{{ track.title }}</h2>
                <p class="break-words">{{ track.artist }}</p>
                <p class="mt-1 text-sm text-sable-700">{{ track.genre }}, {{ track.country }}</p>
            </div>

            <div v-if="$page.props.isAdmin" class="flex shrink-0 -mx-2.5">
                <Link
                    :href="route('tracks.edit', track)"
                    class="flex items-center justify-center size-10 rounded-md text-sable-700 hover:bg-sable-300 hover:text-sable-950"
                    :aria-label="`Modifier ${track.title}`"
                    @click.stop
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 20h4L19 9l-4-4L4 16zM13 7l4 4" />
                    </svg>
                </Link>
                <button
                    type="button"
                    class="flex items-center justify-center size-10 rounded-md text-sable-700 hover:bg-argile-600 hover:text-white"
                    :aria-label="`Supprimer ${track.title}`"
                    @click.stop="emit('delete', track)"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5" />
                    </svg>
                </button>
            </div>
        </div>
    </article>
</template>
