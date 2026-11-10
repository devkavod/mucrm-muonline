<script setup>
import { Diamond } from 'lucide-vue-next'

defineProps({
    title: { type: String, default: '' },
    gold: { type: String, default: '' },
    subtitle: { type: String, default: '' },
})
</script>

<template>
    <div class="mb-9 text-center">
        <div class="mx-auto mb-4 flex max-w-sm items-center justify-center gap-4" aria-hidden="true">
            <span class="h-px flex-1 bg-gradient-to-r from-transparent to-blue-500/50" />
            <Diamond :size="22" :stroke-width="1.5" class="text-blue-400" />
            <span class="h-px flex-1 bg-gradient-to-l from-transparent to-blue-500/50" />
        </div>

        <h2 class="display text-3xl sm:text-4xl">
            {{ title }}<template v-if="gold">&nbsp;<span class="text-gold">{{ gold }}</span></template>
        </h2>
        <p v-if="subtitle" class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-zinc-300">{{ subtitle }}</p>
        <slot />
    </div>
</template>
