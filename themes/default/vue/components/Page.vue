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
    <section class="overflow-hidden rounded border border-zinc-900 bg-zinc-950">
        <div class="flex items-center justify-between gap-3 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent p-2">
            <h1 class="text-xs font-semibold uppercase tracking-wider text-white">{{ title }}</h1>
            <Link v-if="back" :href="back" class="text-[10px] font-semibold uppercase tracking-wider text-zinc-400 hover:text-blue-400">
                Voltar
            </Link>
        </div>
        <div class="space-y-3 p-3 text-sm text-zinc-300">
            <slot />
        </div>
    </section>
</template>
