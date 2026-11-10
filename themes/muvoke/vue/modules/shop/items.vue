<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import Section from '@theme/components/Section.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import { itemImage, money, rows } from '@theme/lib/list'

const props = defineProps(['category', 'subCategory', 'items', 'coin', 'filters'])

const page = usePage()
const list = computed(() => rows(props.items))
const subs = computed(() => rows(props.category?.sub_categories))
const logged = computed(() => Boolean(page.props.auth?.user))
</script>

<template>
    <Section :title="`Shopping ${category?.name || ''} / ${subCategory?.name || ''}`">
        <div class="grid grid-cols-1 gap-3 p-4 lg:grid-cols-12">
            <aside class="flex flex-col gap-1 lg:col-span-3">
                <h2 class="px-1 text-xs font-semibold uppercase tracking-wider text-zinc-400">Subcategorias</h2>
                <Link
                    v-for="sub in subs"
                    :key="sub.id || sub.slug"
                    :href="route('shoppings.category.subcategory', { category: category.slug, subcategory: sub.slug })"
                    :class="['flex items-center justify-between rounded border px-3 py-2 text-xs', sub.slug === subCategory?.slug ? 'border-blue-900 bg-blue-950/30 text-white' : 'border-zinc-900 bg-zinc-950 text-zinc-300']"
                >
                    <span class="truncate">{{ sub.name }}</span>
                </Link>
            </aside>
            <div class="space-y-3 lg:col-span-9">
                <FilterForm :action="route('shoppings.category.subcategory', { category: category.slug, subcategory: subCategory.slug })">
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-12">
                        <input name="search" :value="filters?.search || ''" placeholder="Buscar por nome do item..." class="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-white sm:col-span-6" />
                        <select name="order" :value="filters?.order || ''" class="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-zinc-300 sm:col-span-3">
                            <option value="">Ordenar por preço</option>
                            <option value="price_asc">Preço: Crescente</option>
                            <option value="price_desc">Preço: Decrescente</option>
                        </select>
                        <button type="submit" class="sm:col-span-3">Buscar</button>
                    </div>
                </FilterForm>
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <template v-if="list.length">
                        <article v-for="item in list" :key="item.id" class="flex flex-col justify-between rounded border border-zinc-900 bg-zinc-950 p-2.5">
                            <div class="mb-2 flex aspect-video items-center justify-center rounded border border-zinc-900 bg-zinc-900/50">
                                <img :src="itemImage(item.proto?.image)" :alt="item.proto?.name || ''" class="h-16 w-16 object-contain" />
                            </div>
                            <h3 class="truncate text-xs font-semibold uppercase tracking-wider text-white">{{ item.proto?.name }}</h3>
                            <p class="mt-2 flex items-center justify-between rounded bg-zinc-900/90 px-2 py-1.5 text-xs">
                                <span class="text-zinc-400">Preço:</span>
                                <span class="font-semibold text-white">{{ money(item.price) }} <span class="uppercase text-blue-400">{{ coin?.name }}</span></span>
                            </p>
                            <Link
                                v-if="logged"
                                :href="route('shoppings.category.subcategory.show_item', { category: category.slug, subcategory: subCategory.slug, item: item.id })"
                                class="mt-2 rounded border border-blue-500/40 bg-blue-900/30 py-2 text-center text-[10px] font-bold uppercase tracking-widest text-white"
                            >Comprar</Link>
                            <p v-else class="mt-2 rounded bg-zinc-800 py-2 text-center text-[10px] font-bold uppercase text-zinc-500">Bloqueado</p>
                        </article>
                    </template>
                    <p v-else class="col-span-full py-16 text-center text-sm italic text-zinc-500">Nenhum item encontrado nesta subcategoria.</p>
                </div>
                <Pager :source="items" />
            </div>
        </div>
    </Section>
</template>
