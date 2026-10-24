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
    <label ref="root" class="block space-y-1">
        <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">{{ label }}</span>
        <slot />
        <span v-if="message" class="block text-[11px] text-rose-400">{{ message }}</span>
    </label>
</template>

<!-- Equivalente ao `control` do Field React: aplicado aos campos que vêm no slot. -->
<style scoped>
:slotted(input),
:slotted(select),
:slotted(textarea) {
    width: 100%;
    border-radius: 0.25rem;
    border: 1px solid #27272a;
    background-color: rgb(24 24 27 / 0.9);
    padding: 0.5rem 0.75rem;
    font-size: 0.75rem;
    line-height: 1rem;
    color: #fff;
    outline: none;
    transition: color 150ms, background-color 150ms, border-color 150ms;
}

:slotted(input::placeholder),
:slotted(textarea::placeholder) {
    color: #52525b;
}

:slotted(input:focus),
:slotted(select:focus),
:slotted(textarea:focus) {
    border-color: rgb(59 130 246 / 0.7);
}
</style>
