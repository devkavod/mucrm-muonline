<script setup>
import { computed, ref } from 'vue'
import { src } from '@mucrm/asset'

const props = defineProps({
    modals: { type: Array, default: () => [] },
    size: { type: Object, default: () => ({}) },
})

const open = ref(props.modals.length > 0)
const modal = computed(() => props.modals[0] || null)

const style = computed(() => {
    const width = props.size?.width || 800
    const height = props.size?.height || 800

    return {
        maxWidth: typeof width === 'number' ? `${width}px` : width,
        maxHeight: typeof height === 'number' ? `${height}px` : height,
    }
})
</script>

<template>
    <div v-if="open && modal" class="fixed inset-0 z-[999] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm" @click.self="open = false">
        <div class="relative flex h-full w-full items-center justify-center overflow-hidden rounded-2xl border border-zinc-800 bg-panel" :style="style">
            <button type="button" aria-label="Fechar" class="absolute right-4 top-4 z-10 flex h-9 w-9 items-center justify-center rounded-full border border-zinc-700 bg-black/70 text-zinc-200 hover:text-white" @click="open = false">✕</button>

            <img :src="src(`platform/sliders/${modal.image}`)" alt="" class="h-full w-full object-cover" />

            <div v-if="modal.description || modal.url" class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 bg-gradient-to-t from-zinc-950 to-transparent p-8">
                <p v-if="modal.description" class="max-w-md text-sm text-zinc-200">{{ modal.description }}</p>
                <a v-if="modal.url" :href="modal.url" class="btn-primary btn-sm shrink-0">Saiba mais ↗</a>
            </div>
        </div>
    </div>
</template>
