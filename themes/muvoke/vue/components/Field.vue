<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'

const props = defineProps({
    label: {
        type: String,
        default: '',
    },
    name: {
        type: String,
        default: '',
    },
    error: {
        type: [String, Array],
        default: '',
    },
    /** Texto de ajuda exibido quando não há erro. */
    hint: {
        type: String,
        default: '',
    },
    /** Componente de ícone (lucide) exibido dentro do campo, à esquerda. */
    icon: {
        type: [Object, Function],
        default: null,
    },
})

const page = usePage()
const root = ref(null)

function messageOf(value) {
    if (typeof value === 'string') {
        return value
    }

    if (Array.isArray(value)) {
        return messageOf(value[0])
    }

    return ''
}

const message = computed(() => {
    const errors = page.props.errors
    const server = props.name && errors && typeof errors === 'object' ? errors[props.name] : ''

    return messageOf(props.error) || messageOf(server)
})

function mark() {
    root.value?.querySelectorAll('input, select, textarea').forEach((control) => {
        if (message.value) {
            control.setAttribute('aria-invalid', 'true')
        } else {
            control.removeAttribute('aria-invalid')
        }
    })
}

onMounted(mark)
watch(message, mark, { flush: 'post' })
</script>

<template>
    <label ref="root" class="block">
        <span v-if="label" class="mb-1.5 block font-display text-[11px] font-bold uppercase tracking-[0.08em] text-zinc-300">{{ label }}</span>
        <span :class="['field-control relative block', icon ? 'has-icon' : '', $slots.suffix ? 'has-suffix' : '']">
            <component :is="icon" v-if="icon" :size="17" :class="['pointer-events-none absolute left-3.5 top-1/2 z-10 -translate-y-1/2', message ? 'text-blood-400' : 'text-zinc-500']" />
            <slot />
            <span v-if="$slots.suffix" class="absolute right-2 top-1/2 z-10 -translate-y-1/2">
                <slot name="suffix" />
            </span>
        </span>
        <span v-if="message" class="mt-1.5 block text-xs text-blood-300">{{ message }}</span>
        <span v-else-if="hint" class="mt-1.5 block text-xs text-zinc-500">{{ hint }}</span>
    </label>
</template>

<style scoped>
.field-control :slotted(input),
.field-control :slotted(select),
.field-control :slotted(textarea) {
    width: 100%;
    border-radius: 0.75rem;
    border: 1px solid var(--color-zinc-800);
    background-color: rgb(0 0 0 / 0.35);
    padding: 0.75rem 0.95rem;
    font-size: 0.875rem;
    line-height: 1.25rem;
    color: #fff;
    outline: none;
    transition: border-color 150ms, box-shadow 150ms, background-color 150ms;
}

.has-icon :slotted(input),
.has-icon :slotted(select) {
    padding-left: 2.75rem;
}

.has-suffix :slotted(input) {
    padding-right: 3rem;
}

.field-control :slotted(input::placeholder),
.field-control :slotted(textarea::placeholder) {
    color: var(--color-zinc-600);
}

.field-control :slotted(input:hover),
.field-control :slotted(select:hover),
.field-control :slotted(textarea:hover) {
    border-color: var(--color-zinc-700);
}

.field-control :slotted(input:focus),
.field-control :slotted(select:focus),
.field-control :slotted(textarea:focus) {
    border-color: rgb(245 158 11 / 0.7);
    background-color: rgb(0 0 0 / 0.5);
    box-shadow: 0 0 0 3px rgb(245 158 11 / 0.12);
}

.field-control :slotted([aria-invalid='true']) {
    border-color: rgb(240 78 58 / 0.7);
}
</style>
