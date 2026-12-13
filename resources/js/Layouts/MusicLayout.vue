<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import ApplicationMark from '@/Components/ApplicationMark.vue';
import Banner from '@/Components/Banner.vue';

defineProps({
    title: String,
});

const linkClass = (active) => [
    'inline-flex items-center min-h-11 px-3 rounded-md font-semibold transition-colors hover:bg-sable-800',
    active ? 'text-ocre' : 'text-sable-100',
];

const logout = () => router.post(route('logout'));
</script>

<template>
    <div class="min-h-screen flex flex-col bg-sable-200 text-sable-900">
        <Head :title="title" />

        <Banner />

        <header class="bg-sable-900">
            <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-x-6" aria-label="Navigation principale">
                <Link :href="route('index')" class="flex items-center gap-3 min-h-11 text-sable-100">
                    <ApplicationMark class="size-10" />
                    <span class="font-titre text-lg">Sahel Sound</span>
                </Link>

                <div class="flex flex-wrap items-center -mx-3 sm:mx-0">
                    <Link :href="route('index')" :class="linkClass(route().current('index'))">
                        Morceaux
                    </Link>
                    <Link v-if="$page.props.isAdmin" :href="route('tracks.create')" :class="linkClass(route().current('tracks.create'))">
                        Ajouter
                    </Link>

                    <template v-if="$page.props.auth.user">
                        <Link :href="route('playlists.index')" :class="linkClass(route().current('playlists.*'))">
                            Mes playlists
                        </Link>
                        <Link :href="route('dashboard')" :class="linkClass(false)">
                            Mon espace
                        </Link>
                        <button type="button" :class="linkClass(false)" @click="logout">
                            Déconnexion
                        </button>
                    </template>
                    <template v-else>
                        <Link :href="route('login')" :class="linkClass(false)">
                            Connexion
                        </Link>
                        <Link :href="route('register')" :class="linkClass(false)">
                            Inscription
                        </Link>
                    </template>
                </div>
            </nav>
        </header>

        <slot name="hero" />

        <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <slot name="content" />
        </main>

        <slot name="player" />
    </div>
</template>
