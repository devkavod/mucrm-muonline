<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import PageHeader from '@theme/components/PageHeader.vue'
import { rows } from '@theme/lib/list'

const props = defineProps(['shoppings', 'shoppings_combo'])

const groups = computed(() => [
    { title: 'Shoppings', list: rows(props.shoppings), to: 'shoppings.category' },
    { title: 'Combos', list: rows(props.shoppings_combo), to: 'shoppings.combo.category' },
].filter((group) => group.list.length))
</script>

<template>
    <PageHeader eyebrow="Loja" title="Nossos" gold="shoppings" subtitle="Escolha um shopping para ver as categorias e montar seu item." />

    <section v-for="group in groups" :key="group.title" class="space-y-4">
        <h2 class="font-display text-lg font-extrabold uppercase text-white">{{ group.title }}</h2>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <Link
                v-for="shop in group.list"
                :key="shop.id || shop.slug"
                :href="route(group.to, { category: shop.slug })"
                class="card group relative flex flex-col overflow-hidden p-6 transition-all hover:-translate-y-0.5 hover:border-blue-500/50"
            >
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_100%_0%,rgba(255,120,28,0.14),transparent_55%)] opacity-0 transition-opacity group-hover:opacity-100" />
                <h3 class="relative font-display text-xl font-extrabold uppercase text-white">{{ shop.name }}</h3>
                <p v-if="shop.description" class="relative mt-2 flex-1 text-sm leading-relaxed text-zinc-400">{{ shop.description }}</p>
                <span class="link-more relative mt-5">Acessar ›</span>
            </Link>
        </div>
    </section>

    <p v-if="!groups.length" class="empty">Nenhum shopping disponível no momento.</p>
</template>
