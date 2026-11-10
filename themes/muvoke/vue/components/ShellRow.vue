<script setup>
defineProps({
    label: {
        type: [String, Number],
        default: '',
    },
    value: {
        type: [String, Number],
        default: '',
    },
    valueClass: {
        type: String,
        default: 'text-white font-medium',
    },
})
</script>

<template>
    <div class="flex items-center justify-between rounded bg-zinc-900/60 p-2 text-xs">
        <span class="text-zinc-400">{{ label }}</span>
        <span :class="valueClass">{{ value }}</span>
    </div>
</template>
