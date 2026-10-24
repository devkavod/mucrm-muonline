<script setup>
defineProps({
    title: {
        type: String,
        default: '',
    },
})
</script>

<template>
    <section class="overflow-hidden rounded border border-zinc-900 bg-zinc-950">
        <div class="border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2">
            <h2 class="text-xs font-semibold uppercase tracking-wider text-white">{{ title }}</h2>
        </div>
        <slot />
    </section>
</template>
