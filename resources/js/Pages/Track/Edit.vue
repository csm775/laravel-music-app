<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TrackFields from '@/Components/TrackFields.vue';

const props = defineProps({
    track: {
        type: Object,
        required: true,
    },
    genres: Array,
    countries: Array,
});

const form = useForm({
    title: props.track.title,
    artist: props.track.artist,
    genre: props.track.genre,
    country: props.track.country,
});

const submit = () => form.put(route('tracks.update', props.track));
</script>

<template>
    <MusicLayout :title="`Modifier ${track.title}`">
        <template #content>
            <h1 class="font-titre text-3xl sm:text-4xl">Modifier le morceau</h1>

            <div class="mt-6 flex flex-col-reverse md:flex-row items-start gap-6">
                <form class="w-full max-w-2xl bg-white rounded-lg p-5 sm:p-8 space-y-6" @submit.prevent="submit">
                    <TrackFields v-model:form="form" :genres="genres" :countries="countries" />

                    <div class="flex items-center gap-4">
                        <PrimaryButton class="h-11" :disabled="form.processing">Enregistrer</PrimaryButton>
                        <Link :href="route('index')" class="font-semibold underline">Annuler</Link>
                    </div>
                </form>

                <img :src="`/storage/${track.image}`" :alt="`Pochette de ${track.title}`" class="w-32 md:w-64 aspect-square rounded-lg object-cover">
            </div>
        </template>
    </MusicLayout>
</template>
