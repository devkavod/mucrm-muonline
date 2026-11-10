<script setup>
defineProps({
    title: {
        type: String,
        default: '',
    },
    plain: {
        type: Boolean,
        default: false,
    },
})
</script>

<template>
    <section :class="['overflow-hidden border border-zinc-800 bg-panel', plain ? '' : 'rounded-2xl']">
        <div v-if="title || $slots.action" class="card-head">
            <h2 class="card-title">{{ title }}</h2>
            <slot name="action" />
        </div>

        <slot />
    </section>
</template>
