<script setup>
import { Link } from '@inertiajs/vue3';
import ApplicationMark from '@/Components/ApplicationMark.vue';
</script>

<template>
    <Link :href="route('index')" class="flex flex-col items-center gap-3">
        <ApplicationMark class="size-20" />
        <span class="font-titre text-2xl text-argile-700">Sahel Sound</span>
    </Link>
</template>
