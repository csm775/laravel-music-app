<script setup>
import { onUnmounted, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import MusicLayout from '@/Layouts/MusicLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TrackFields from '@/Components/TrackFields.vue';

defineProps({
    genres: Array,
    countries: Array,
});

const form = useForm({
    title: '',
    artist: '',
    genre: '',
    country: '',
    image: null,
    audio: null,
});

// Mêmes limites (en Mo) que la validation de TrackController.
const limits = { image: 5, audio: 20 };
const preview = ref(null);

const clearPreview = () => {
    if (preview.value) {
        URL.revokeObjectURL(preview.value);
        preview.value = null;
    }
};

const selectFile = (field, event) => {
    const file = event.target.files[0] ?? null;

    form.clearErrors(field);

    if (field === 'image') {
        clearPreview();
    }

    if (file && file.size > limits[field] * 1024 * 1024) {
        form[field] = null;
        event.target.value = '';
        form.setError(field, `Ce fichier dépasse ${limits[field]} Mo.`);

        return;
    }

    form[field] = file;

    if (file && field === 'image') {
        preview.value = URL.createObjectURL(file);
    }
};

onUnmounted(clearPreview);

const submit = () => form.post(route('tracks.store'));

const fileClass = 'mt-1 block w-full text-sm file:me-4 file:h-11 file:px-4 file:rounded-md file:border-0 file:bg-sable-200 file:font-semibold file:text-sable-900 hover:file:bg-sable-300';
</script>

<template>
    <MusicLayout title="Ajouter un morceau">
        <template #content>
            <h1 class="font-titre text-3xl sm:text-4xl">Ajouter un morceau</h1>

            <form class="mt-6 max-w-2xl bg-white rounded-lg p-5 sm:p-8 space-y-6" @submit.prevent="submit">
                <TrackFields v-model:form="form" :genres="genres" :countries="countries" />

                <div class="flex items-start gap-4">
                    <div class="min-w-0 flex-1">
                        <InputLabel for="image" value="Pochette (image, 5 Mo maximum)" />
                        <input id="image" type="file" accept="image/jpeg,image/png,image/webp,image/gif" :class="fileClass" required @change="selectFile('image', $event)">
                        <InputError class="mt-2" :message="form.errors.image" />
                    </div>
                    <img v-if="preview" :src="preview" alt="Aperçu de la pochette" class="size-20 rounded object-cover">
                </div>

                <div>
                    <InputLabel for="audio" value="Fichier audio (MP3, WAV ou OGG, 20 Mo maximum)" />
                    <input id="audio" type="file" accept=".mp3,.wav,.ogg" :class="fileClass" required @change="selectFile('audio', $event)">
                    <InputError class="mt-2" :message="form.errors.audio" />
                </div>

                <progress v-if="form.progress" :value="form.progress.percentage" max="100" class="w-full accent-argile-500">
                    {{ form.progress.percentage }} %
                </progress>

                <div class="flex items-center gap-4">
                    <PrimaryButton class="h-11" :disabled="form.processing">Ajouter le morceau</PrimaryButton>
                    <Link :href="route('index')" class="font-semibold underline">Annuler</Link>
                </div>
            </form>
        </template>
    </MusicLayout>
</template>
