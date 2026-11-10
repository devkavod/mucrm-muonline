<script setup>
defineProps({
    title: {
        type: String,
        default: '',
    },
})
</script>

<template>
    <section class="card overflow-hidden">
        <div class="card-head">
            <h2 class="card-title">{{ title }}</h2>
        </div>
        <slot />
    </section>
</template>
