<script setup>
defineProps({
    title: {
        type: String,
        default: '',
    },
})
</script>

<template>
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
        <div class="border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-3.5">
            <h2 class="font-display text-sm font-extrabold uppercase text-white">{{ title }}</h2>
        </div>
        <slot />
    </section>
</template>
