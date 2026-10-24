<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Section from '@theme/components/Section.vue'
import { rows } from '@theme/lib/list'

const props = defineProps(['category', 'combo'])

const subs = computed(() => rows(props.category?.sub_categories))
const name = computed(() => (props.combo ? 'shoppings.combo.category.subcategory' : 'shoppings.category.subcategory'))
</script>

<template>
    <Section :title="`Shopping ${category?.name || ''}`">
        <div class="grid grid-cols-1 gap-3 p-4 lg:grid-cols-12">
            <aside class="flex flex-col gap-1 lg:col-span-3">
                <h2 class="px-1 py-1 text-xs font-semibold uppercase tracking-wider text-zinc-400">Subcategorias</h2>
                <Link
                    v-for="sub in subs"
                    :key="sub.id || sub.slug"
                    :href="route(name, { category: category.slug, subcategory: sub.slug })"
                    class="flex items-center justify-between rounded border border-zinc-900 bg-zinc-950 px-3 py-2 text-xs text-zinc-300 hover:border-zinc-800 hover:text-white"
                >
                    <span class="truncate">{{ sub.name }}</span>
                    <span class="text-zinc-600">›</span>
                </Link>
            </aside>
            <div class="flex min-h-80 flex-col items-center justify-center rounded border border-zinc-900 bg-zinc-950 p-8 text-center lg:col-span-9">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-white">Nenhum shopping selecionado</h3>
                <p class="mt-2 max-w-sm text-xs text-zinc-500">Selecione uma das subcategorias no menu ao lado para listar os itens disponíveis para compra.</p>
            </div>
        </div>
    </Section>
</template>
