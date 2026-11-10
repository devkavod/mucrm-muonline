<script setup>
import { theme_src } from '@mucrm/asset'

defineProps({
    eyebrow: { type: String, default: '' },
    title: { type: String, default: '' },
    gold: { type: String, default: '' },
    subtitle: { type: String, default: '' },
    /** Mostra o banner do tema ao fundo. */
    banner: { type: Boolean, default: true },
})

const image = theme_src('images/banner.jpg')
</script>

<template>
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
        <div v-if="banner && image" class="absolute inset-0 bg-cover bg-center opacity-35" :style="{ backgroundImage: `url('${image}')` }" />
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,10,9,0.97)_0%,rgba(11,10,9,0.82)_55%,rgba(11,10,9,0.45)_100%)]" />
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_90%_10%,rgba(255,138,28,0.16),transparent_45%)]" />

        <div class="relative flex flex-col gap-6 px-6 py-9 sm:px-10 sm:py-11 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <p v-if="eyebrow" class="eyebrow">{{ eyebrow }}</p>
                <h1 class="display mt-3 break-words text-3xl sm:text-5xl">
                    {{ title }}<template v-if="gold">&nbsp;<span class="text-gold">{{ gold }}</span></template>
                </h1>
                <p v-if="subtitle" class="mt-3 max-w-2xl text-sm leading-relaxed text-zinc-300">{{ subtitle }}</p>
            </div>
            <div v-if="$slots.default" class="shrink-0">
                <slot />
            </div>
        </div>
        <slot name="footer" />
    </section>
</template>
