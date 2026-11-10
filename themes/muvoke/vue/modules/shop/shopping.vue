<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Section from '@theme/components/Section.vue'
import { rows } from '@theme/lib/list'

const props = defineProps(['shoppings', 'shoppings_combo'])

const unique = computed(() => rows(props.shoppings))
const combo = computed(() => rows(props.shoppings_combo))
</script>

<template>
    <Section title="Nossos Shoppings">
        <div class="space-y-8 p-4">
            <div v-if="unique.length">
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-zinc-400">Shoppings Únicos</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <article v-for="shop in unique" :key="shop.id || shop.slug" class="flex h-full flex-col rounded border border-zinc-800 bg-zinc-900/50 p-6">
                        <h3 class="text-xl font-semibold text-zinc-100">{{ shop.name }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-zinc-400">{{ shop.description }}</p>
                        <Link :href="route('shoppings.category', { category: shop.slug })" class="mt-6 rounded border border-blue-500/50 bg-blue-900/40 px-4 py-2 text-center text-xs font-bold uppercase tracking-wider text-white">Acessar</Link>
                    </article>
                </div>
            </div>
            <div v-if="combo.length">
                <h2 class="mb-4 text-xs font-semibold uppercase tracking-wider text-zinc-400">Shoppings Combo</h2>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <article v-for="shop in combo" :key="shop.id || shop.slug" class="flex h-full flex-col rounded border border-zinc-800 bg-zinc-900/50 p-6">
                        <h3 class="text-xl font-semibold text-zinc-100">{{ shop.name }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-zinc-400">{{ shop.description }}</p>
                        <Link :href="route('shoppings.combo.category', { category: shop.slug })" class="mt-6 rounded border border-blue-500/50 bg-blue-900/40 px-4 py-2 text-center text-xs font-bold uppercase tracking-wider text-white">Acessar</Link>
                    </article>
                </div>
            </div>
            <p v-if="!unique.length && !combo.length" class="py-16 text-center text-sm italic text-zinc-500">Nenhum shopping disponível</p>
        </div>
    </Section>
</template>
