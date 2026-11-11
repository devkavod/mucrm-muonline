<script setup>
import { Link } from '@inertiajs/vue3'

/** Lista de subcategorias de um shopping, usada nas páginas da loja. */
defineProps({
    category: { type: Object, default: () => ({}) },
    subs: { type: Array, default: () => [] },
    current: { type: String, default: '' },
    /**
     * Nome da rota da subcategoria (shoppings.category.subcategory ou a versão combo).
     * Não se chama "to" para não esconder o helper to() dentro do template.
     */
    target: { type: String, required: true },
})
</script>

<template>
    <aside class="card overflow-hidden lg:sticky lg:top-24">
        <div class="card-head py-3.5">
            <h2 class="card-title">{{ category?.name || 'Shopping' }}</h2>
        </div>
        <nav class="flex gap-1.5 overflow-x-auto p-2 lg:flex-col lg:gap-1 lg:overflow-visible">
            <Link
                v-for="sub in subs"
                :key="sub.id || sub.slug"
                :href="to(target, { category: category.slug, subcategory: sub.slug })"
                :class="[
                    'shrink-0 rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors lg:w-full',
                    sub.slug === current ? 'bg-blue-950/70 text-blue-300 shadow-[inset_2px_0_0_var(--color-blue-400)]' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white',
                ]"
            >
                {{ sub.name }}
            </Link>
            <p v-if="!subs.length" class="px-3 py-2 text-sm text-zinc-500">Nenhuma subcategoria.</p>
        </nav>
        <div class="border-t border-zinc-800 p-3">
            <Link :href="to('shoppings')" class="btn-soft btn-sm w-full">Todos os shoppings</Link>
        </div>
    </aside>
</template>
