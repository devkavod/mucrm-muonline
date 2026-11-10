<script setup>
import Shell from './Shell.vue'
</script>

<template>
    <Shell>
        <div class="relative">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-64 bg-[radial-gradient(ellipse_at_top,rgba(245,158,11,0.08),transparent_70%)]" />
            <div class="relative mx-auto w-full max-w-[1400px] space-y-8 px-4 py-10 sm:px-6 lg:py-12">
                <slot />
            </div>
        </div>
    </Shell>
</template>
