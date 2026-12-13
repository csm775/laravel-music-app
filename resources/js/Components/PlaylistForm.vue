<script setup>
import { Link } from '@inertiajs/vue3';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    tracks: Array,
    button: String,
    cancelUrl: String,
});

const form = defineModel('form', { type: Object });

const emit = defineEmits(['submit']);
</script>

<template>
    <form class="mt-6 max-w-2xl bg-white rounded-lg p-5 sm:p-8 space-y-6" @submit.prevent="emit('submit')">
        <div>
            <InputLabel for="title" value="Titre de la playlist" />
            <TextInput id="title" v-model="form.title" type="text" class="mt-1 block w-full" maxlength="255" required />
            <InputError class="mt-2" :message="form.errors.title" />
        </div>

        <fieldset>
            <legend class="font-medium text-sm text-sable-700">Morceaux ({{ form.tracks.length }} choisis)</legend>
            <div class="mt-2 max-h-96 overflow-y-auto">
                <label v-for="track in tracks" :key="track.uuid" class="flex items-center gap-3 p-2 rounded-md cursor-pointer hover:bg-sable-100">
                    <input v-model="form.tracks" type="checkbox" :value="track.uuid" class="size-5 rounded border-sable-400 text-argile-600 focus:ring-argile-500">
                    <img :src="`/storage/${track.image}`" alt="" class="size-12 rounded object-cover">
                    <span class="min-w-0">
                        <span class="block font-bold break-words">{{ track.title }}</span>
                        <span class="block text-sm break-words">{{ track.artist }}</span>
                    </span>
                </label>
                <p v-if="!tracks.length">Aucun morceau pour le moment.</p>
            </div>
            <InputError class="mt-2" :message="form.errors.tracks" />
        </fieldset>

        <div class="flex items-center gap-4">
            <PrimaryButton class="h-11" :disabled="form.processing">{{ button }}</PrimaryButton>
            <Link :href="cancelUrl" class="font-semibold underline">Annuler</Link>
        </div>
    </form>
</template>
