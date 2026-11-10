<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
    title: {
        type: String,
        default: '',
    },
    /** Texto curto abaixo do título. */
    description: {
        type: String,
        default: '',
    },
    /** Trilha acima do título: [{ label, href }]. */
    crumbs: {
        type: Array,
        default: () => [],
    },
    /** Mantido por compatibilidade com páginas antigas: vira um link "Voltar" na trilha. */
    back: {
        type: String,
        default: '',
    },
})
</script>

<template>
    <section class="card overflow-hidden">
        <div class="relative overflow-hidden border-b border-zinc-800 px-5 py-5 sm:px-6">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-950/60 to-transparent" />
            <div class="relative flex flex-wrap items-end justify-between gap-3">
                <div class="min-w-0">
                    <nav v-if="crumbs.length || back" class="mb-1.5 flex flex-wrap items-center gap-1.5 text-xs text-zinc-500" aria-label="Trilha">
                        <template v-if="crumbs.length">
                            <template v-for="crumb in crumbs" :key="crumb.label">
                                <Link :href="crumb.href" class="transition-colors hover:text-blue-300">{{ crumb.label }}</Link>
                                <span class="text-zinc-700">/</span>
                            </template>
                        </template>
                        <template v-else>
                            <Link :href="back" class="transition-colors hover:text-blue-300">Voltar</Link>
                            <span class="text-zinc-700">/</span>
                        </template>
                    </nav>
                    <h1 class="font-display text-xl font-extrabold uppercase text-white">{{ title }}</h1>
                    <p v-if="description" class="mt-1 text-sm text-zinc-400">{{ description }}</p>
                </div>
                <slot name="actions" />
            </div>
        </div>
        <div class="space-y-5 p-5 text-sm text-zinc-300 sm:p-6">
            <slot />
        </div>
    </section>
</template>
