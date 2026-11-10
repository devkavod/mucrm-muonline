<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    title: {
        type: String,
        default: '',
    },
    back: {
        type: String,
        default: '',
    },
})
</script>

<template>
    <section class="overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-3.5">
            <h1 class="font-display text-base font-extrabold uppercase text-white">{{ title }}</h1>
            <Link v-if="back" :href="back" class="link-more">‹ Voltar</Link>
        </div>
        <div class="space-y-4 p-5 text-sm text-zinc-300">
            <slot />
        </div>
    </section>
</template>
