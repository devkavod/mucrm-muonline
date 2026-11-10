<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import ShopNav from '@theme/components/ShopNav.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import { itemImage, money, rows } from '@theme/lib/list'
import { openLogin } from '@theme/lib/login'

const props = defineProps(['category', 'subCategory', 'items', 'coin', 'filters'])

const page = usePage()
const list = computed(() => rows(props.items))
const subs = computed(() => rows(props.category?.sub_categories))
const logged = computed(() => Boolean(page.props.auth?.user))
</script>

<template>
    <div class="grid items-start gap-5 lg:grid-cols-[260px_1fr]">
        <ShopNav :category="category" :subs="subs" :current="subCategory?.slug" to="shoppings.category.subcategory" />

        <section class="card min-w-0 overflow-hidden">
            <div class="card-head">
                <h1 class="font-display text-lg font-extrabold uppercase text-white">{{ subCategory?.name }}</h1>
                <span class="chip">{{ category?.name }}</span>
            </div>

            <FilterForm :action="route('shoppings.category.subcategory', { category: category.slug, subcategory: subCategory.slug })">
                <div class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_200px_auto]">
                    <input name="search" :value="filters?.search || ''" placeholder="Buscar item..." class="input" />
                    <select name="order" :value="filters?.order || ''" class="input">
                        <option value="">Ordenar</option>
                        <option value="price_asc">Menor preço</option>
                        <option value="price_desc">Maior preço</option>
                    </select>
                    <button type="submit">Buscar</button>
                </div>
            </FilterForm>

            <div v-if="list.length" class="grid grid-cols-2 gap-4 p-4 sm:grid-cols-3 xl:grid-cols-4">
                <article v-for="item in list" :key="item.id" class="flex flex-col rounded-2xl border border-zinc-800 bg-black/25 p-4 transition-colors hover:border-blue-500/40">
                    <div class="flex aspect-[4/3] items-center justify-center rounded-xl bg-[radial-gradient(circle,rgba(255,138,28,0.10),transparent_70%)]">
                        <img :src="itemImage(item.proto?.image)" :alt="item.proto?.name || ''" class="h-16 w-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)]" />
                    </div>
                    <p class="mt-3 line-clamp-2 text-center text-sm font-semibold text-zinc-100">{{ item.proto?.name }}</p>
                    <div class="mt-auto pt-4">
                        <p class="text-center font-display text-base font-extrabold text-white">{{ money(item.price) }} <span class="text-[11px] font-bold text-blue-400">{{ coin?.name }}</span></p>
                        <Link
                            v-if="logged"
                            :href="route('shoppings.category.subcategory.show_item', { category: category.slug, subcategory: subCategory.slug, item: item.id })"
                            class="btn-primary btn-sm mt-2 w-full"
                        >Montar e comprar</Link>
                        <button v-else type="button" class="btn-ghost btn-sm mt-2 w-full" @click="openLogin">Entrar para comprar</button>
                    </div>
                </article>
            </div>
            <div v-else class="p-4"><p class="empty">Nenhum item encontrado nesta subcategoria.</p></div>

            <div class="px-4 pb-5"><Pager :source="items" /></div>
        </section>
    </div>
</template>
