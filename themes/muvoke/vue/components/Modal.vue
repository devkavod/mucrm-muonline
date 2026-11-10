<script setup>
import { onMounted, onUnmounted, watch } from 'vue'
import { router } from '@inertiajs/vue3'
import { X } from 'lucide-vue-next'

const props = defineProps({
    open: { type: Boolean, default: false },
    title: { type: String, default: '' },
    width: { type: String, default: 'max-w-md' },
    closeOnNavigate: { type: Boolean, default: true },
})

const emit = defineEmits(['close'])

function close() {
    emit('close')
}

function onKey(event) {
    if (props.open && event.key === 'Escape') {
        close()
    }
}

let stopNavigate = null

watch(() => props.open, (value) => {
    document.documentElement.style.overflow = value ? 'hidden' : ''
})

onMounted(() => {
    document.addEventListener('keydown', onKey)
    stopNavigate = router.on('navigate', () => {
        if (props.closeOnNavigate) {
            close()
        }
    })
})

onUnmounted(() => {
    document.removeEventListener('keydown', onKey)
    document.documentElement.style.overflow = ''
    stopNavigate?.()
})
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200"
            enter-from-class="opacity-0"
            leave-active-class="transition duration-150"
            leave-to-class="opacity-0"
        >
            <div v-if="open" class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm" @click.self="close">
                <div :class="['relative max-h-[90vh] w-full overflow-y-auto rounded-2xl border border-zinc-800 bg-panel shadow-[0_40px_80px_-20px_rgba(0,0,0,0.95)]', width]" role="dialog" aria-modal="true">
                    <div v-if="title" class="flex items-center justify-between gap-4 border-b border-zinc-800 bg-gradient-to-r from-blue-950/60 to-transparent px-6 py-4">
                        <h2 class="font-display text-base font-extrabold uppercase text-white">{{ title }}</h2>
                        <button type="button" aria-label="Fechar" class="flex h-8 w-8 items-center justify-center rounded-full text-zinc-400 transition-colors hover:bg-zinc-800 hover:text-white" @click="close">
                            <X :size="18" />
                        </button>
                    </div>
                    <slot />
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
