<script setup>
import { computed, nextTick, ref, watch } from 'vue'
import { fenrirTone, itemFlags } from './ItemTip.helpers'

const props = defineProps({
    tip: {
        type: Object,
        default: null,
    },
    image: {
        type: String,
        default: '',
    },
})

const node = ref(null)
const box = ref(null)

const flags = computed(() => itemFlags(props.tip?.item))

const border = computed(() => {
    if (flags.value.fenrir) return 'border-orange-500/40 shadow-orange-950/50'
    if (flags.value.ancient) return 'border-yellow-500/40 shadow-yellow-950/50'
    if (flags.value.excellent) return 'border-blue-500/40 shadow-blue-950/50'

    return 'border-zinc-800/80 shadow-2xl'
})

const frame = computed(() => {
    if (flags.value.fenrir) return 'border-orange-500/30 bg-orange-900/10'
    if (flags.value.ancient) return 'border-yellow-500/30 bg-yellow-900/10'
    if (flags.value.excellent) return 'border-blue-500/30 bg-blue-900/10'

    return 'border-zinc-800 bg-zinc-900/40'
})

const name = computed(() => {
    if (flags.value.ancient) return 'rounded bg-blue-800 px-2 font-bold text-green-300'
    if (flags.value.fenrir) return `${fenrirTone(flags.value.fenrirType)} font-bold`
    if (flags.value.excellent) return 'font-bold text-blue-400'

    return 'font-medium text-zinc-100'
})

const style = computed(() => ({
    left: `${box.value?.x ?? (props.tip?.clientX ?? 0) + 15}px`,
    top: `${box.value?.y ?? (props.tip?.clientY ?? 0) + 15}px`,
}))

async function place() {
    const tip = props.tip

    if (!tip) {
        box.value = null
        return
    }

    await nextTick()

    const element = node.value

    if (!element) {
        return
    }

    const margin = 12
    const offset = 15
    const width = element.offsetWidth || 320
    const height = element.offsetHeight || 220
    let x = tip.clientX + offset
    let y = tip.clientY + offset

    if (y + height + margin > window.innerHeight) {
        y = Math.max(margin, tip.clientY - height - offset)
    }

    if (x + width + margin > window.innerWidth) {
        x = Math.max(margin, tip.clientX - width - offset)
    }

    box.value = { x, y }
}

watch(() => props.tip, place, { flush: 'post' })
</script>

<template>
    <div
        v-if="tip"
        ref="node"
        :class="['pointer-events-none fixed z-50 min-w-[240px] max-w-md rounded border bg-zinc-950/95 p-4 text-sm backdrop-blur-sm', border]"
        :style="style"
    >
        <div class="mb-2 flex flex-col items-center border-b border-zinc-800 pb-2 text-center">
            <div :class="['flex size-20 items-center justify-center rounded border p-2', frame]">
                <img :src="image" alt="" class="h-full w-full object-contain" />
            </div>
            <h3 :class="['mt-2 leading-tight', name]">{{ tip.name }}</h3>
            <p class="mt-0.5 text-[11px] font-semibold tracking-wider text-zinc-400">
                {{ flags.stackable ? `Quantidade: ${flags.quantity}` : `Level: +${flags.level}` }}
            </p>
        </div>
        <div v-if="flags.html && !flags.stackable" class="space-y-1 text-center text-xs font-medium tracking-wide" v-html="flags.html" />
        <p v-if="tip.note" class="mt-2 text-center text-[11px] text-zinc-400">{{ tip.note }}</p>
    </div>
</template>
