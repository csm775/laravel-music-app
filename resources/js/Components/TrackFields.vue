<!-- Champs communs aux formulaires de création et de modification. -->
<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    genres: Array,
    countries: Array,
});

// Le formulaire Inertia (useForm) de la page parente.
const form = defineModel('form', { type: Object, required: true });

const selectClass = 'mt-1 block w-full h-12 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
</script>

<template>
    <div>
        <InputLabel for="title" value="Titre" />
        <TextInput id="title" v-model="form.title" type="text" class="mt-1 block w-full h-12" maxlength="255" required autofocus />
        <InputError class="mt-2" :message="form.errors.title" />
    </div>

    <div>
        <InputLabel for="artist" value="Artiste" />
        <TextInput id="artist" v-model="form.artist" type="text" class="mt-1 block w-full h-12" maxlength="255" required />
        <InputError class="mt-2" :message="form.errors.artist" />
    </div>

    <div class="grid sm:grid-cols-2 gap-6">
        <div>
            <InputLabel for="genre" value="Genre" />
            <select id="genre" v-model="form.genre" :class="selectClass" required>
                <option value="" disabled>Choisir un genre</option>
                <option v-for="genre in genres" :key="genre" :value="genre">{{ genre }}</option>
            </select>
            <InputError class="mt-2" :message="form.errors.genre" />
        </div>

        <div>
            <InputLabel for="country" value="Pays" />
            <select id="country" v-model="form.country" :class="selectClass" required>
                <option value="" disabled>Choisir un pays</option>
                <option v-for="country in countries" :key="country" :value="country">{{ country }}</option>
            </select>
            <InputError class="mt-2" :message="form.errors.country" />
        </div>
    </div>
</template>
