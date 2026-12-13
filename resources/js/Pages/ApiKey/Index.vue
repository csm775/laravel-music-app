<script setup>
import { ref } from 'vue';
import { router, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import TextInput from '@/Components/TextInput.vue';

defineProps({
    apiKeys: Array,
    newKey: String,
});

/* Création */
const form = useForm({ name: '' });

const submit = () => form.post(route('api-keys.store'), {
    onSuccess: () => form.reset(),
});

/* Modification du nom */
const editing = ref(null);
const editForm = useForm({ name: '' });

const edit = (apiKey) => {
    editing.value = apiKey.uuid;
    editForm.clearErrors();
    editForm.name = apiKey.name;
};

const update = (apiKey) => editForm.put(route('api-keys.update', apiKey), {
    preserveScroll: true,
    onSuccess: () => {
        editing.value = null;
    },
});

/* Suppression */
const destroy = (apiKey) => {
    if (confirm(`Supprimer la clé « ${apiKey.name} » ?`)) {
        router.delete(route('api-keys.destroy', apiKey), { preserveScroll: true });
    }
};
</script>

<template>
    <AppLayout title="Clés API">
        <template #header>
            <h1 class="font-titre text-2xl">Mes clés API</h1>
        </template>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
            <p>
                Une clé API permet de récupérer tes playlists depuis une autre application, avec
                <code class="font-bold">GET /api/playlists</code> et la clé dans le header <code class="font-bold">x-api-key</code>.
            </p>

            <div v-if="newKey" class="rounded-lg border-2 border-argile-500 bg-white p-5" role="status">
                <p class="font-bold">Ta nouvelle clé. Copie-la maintenant, elle ne sera plus affichée.</p>
                <code id="new-key" class="mt-2 block break-all rounded bg-sable-100 p-3">{{ newKey }}</code>
            </div>

            <form class="bg-white rounded-lg p-5" @submit.prevent="submit">
                <InputLabel for="name" value="Nom de la clé" />
                <div class="mt-1 flex flex-wrap gap-3">
                    <TextInput id="name" v-model="form.name" type="text" class="flex-1 min-w-0" maxlength="255" required />
                    <PrimaryButton :disabled="form.processing">Créer la clé</PrimaryButton>
                </div>
                <InputError class="mt-2" :message="form.errors.name" />
            </form>

            <ul v-if="apiKeys.length" class="bg-white rounded-lg divide-y divide-sable-200">
                <li v-for="apiKey in apiKeys" :key="apiKey.uuid" class="p-5">
                    <form v-if="editing === apiKey.uuid" @submit.prevent="update(apiKey)">
                        <div class="flex flex-wrap gap-3">
                            <TextInput v-model="editForm.name" type="text" class="flex-1 min-w-0" maxlength="255" aria-label="Nouveau nom" required />
                            <PrimaryButton :disabled="editForm.processing">Enregistrer</PrimaryButton>
                            <SecondaryButton @click="editing = null">Annuler</SecondaryButton>
                        </div>
                        <InputError class="mt-2" :message="editForm.errors.name" />
                    </form>

                    <div v-else class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-bold break-words">{{ apiKey.name }}</p>
                            <p class="text-sm text-sable-700">Créée le {{ new Date(apiKey.created_at).toLocaleDateString('fr-FR') }}</p>
                        </div>
                        <div class="flex gap-4">
                            <button type="button" class="min-h-11 font-semibold underline" @click="edit(apiKey)">Renommer</button>
                            <button type="button" class="min-h-11 font-semibold text-argile-700 underline" @click="destroy(apiKey)">Supprimer</button>
                        </div>
                    </div>
                </li>
            </ul>

            <p v-else>Tu n'as pas encore de clé API.</p>
        </div>
    </AppLayout>
</template>
