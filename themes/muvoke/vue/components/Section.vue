<script setup>
defineProps({
    title: {
        type: String,
        default: '',
    },
    plain: {
        type: Boolean,
        default: false,
    },
})
</script>

<template>
    <section :class="['overflow-hidden border border-zinc-800 bg-panel', plain ? '' : 'rounded-2xl']">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-3.5">
            <h2 class="font-display text-sm font-extrabold uppercase text-white">{{ title }}</h2>
            <slot name="action" />
        </div>

        <slot />
    </section>
</template>
