<script setup>
defineProps({
    playing: Boolean,
});
</script>

<template>
    <section class="relative h-72 sm:h-96 overflow-hidden bg-argile-500">
        <svg class="absolute inset-0 size-full" viewBox="0 0 1440 400" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
            <g :class="['ondes', { 'ondes-actives': playing }]" fill="none" stroke="#E79F36" stroke-width="14">
                <circle cx="900" cy="235" r="135" />
                <circle cx="900" cy="235" r="185" />
                <circle cx="900" cy="235" r="235" />
                <circle cx="900" cy="235" r="285" />
            </g>
            <circle cx="900" cy="235" r="88" fill="#F5E6C8" />
            <path d="M0 290C180 215 330 225 520 280S850 330 1040 262S1330 225 1440 262V400H0Z" fill="#963A1D" />
            <path d="M1040 262C1130 240 1330 225 1440 262V400H1180C1200 340 1130 290 1040 262Z" fill="#782C17" />
            <path d="M0 330C220 300 400 350 620 345S1000 280 1190 318S1370 345 1440 325V400H0Z" fill="#C59A5E" />
            <path d="M0 378C260 340 470 392 760 384S1230 350 1440 376V401H0Z" fill="#EBD2A3" />
        </svg>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-14">
            <slot />
        </div>
    </section>
</template>

<style scoped>
.ondes circle {
    transform-origin: 900px 235px;
}

@media (prefers-reduced-motion: no-preference) {
    .ondes-actives circle {
        animation: onde 1.6s ease-in-out infinite;
    }

    .ondes-actives circle:nth-child(2) { animation-delay: 0.15s; }
    .ondes-actives circle:nth-child(3) { animation-delay: 0.3s; }
    .ondes-actives circle:nth-child(4) { animation-delay: 0.45s; }
}

@keyframes onde {
    50% { transform: scale(1.06); }
}
</style>
