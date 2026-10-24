<script setup>
import { computed, ref } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import Section from '@theme/components/Section.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import { itemImage, money, rows } from '@theme/lib/list'

const props = defineProps(['category', 'subCategory', 'items', 'coin', 'filters'])

const page = usePage()
const list = computed(() => rows(props.items))
const subs = computed(() => rows(props.category?.sub_categories))
const logged = computed(() => Boolean(page.props.auth?.user))
const details = ref(null)
const confirm = ref(null)
const form = useForm({})

function buy() {
    form.post(route('combo.buy.item', {
        category: props.category.slug,
        subcategory: props.subCategory.slug,
        item: confirm.value.id,
    }))
}
</script>

<template>
    <Section :title="`Shopping ${category?.name || ''} / ${subCategory?.name || ''}`">
        <div class="grid grid-cols-1 gap-6 p-4 lg:grid-cols-12">
            <aside class="flex flex-col gap-2 lg:col-span-3">
                <h2 class="px-2 text-xs font-bold uppercase tracking-widest text-zinc-500">Subcategorias</h2>
                <Link
                    v-for="sub in subs"
                    :key="sub.id || sub.slug"
                    :href="route('shoppings.combo.category.subcategory', { category: category.slug, subcategory: sub.slug })"
                    class="rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2.5 text-sm font-semibold text-zinc-200"
                >{{ sub.name }}</Link>
            </aside>
            <div class="lg:col-span-9">
                <FilterForm :action="route('shoppings.combo.category.subcategory', { category: category.slug, subcategory: subCategory.slug })">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row">
                        <input name="search" :value="filters?.search || ''" placeholder="Buscar por nome do item..." class="flex-1 rounded border border-zinc-800 bg-zinc-900/30 px-4 py-2.5 text-sm" />
                        <select name="order" :value="filters?.order || ''" class="rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2.5 text-sm">
                            <option value="">Ordenar por preço</option>
                            <option value="price_asc">Preço: Crescente</option>
                            <option value="price_desc">Preço: Decrescente</option>
                        </select>
                        <button type="submit">Buscar</button>
                    </div>
                </FilterForm>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <template v-if="list.length">
                        <article v-for="item in list" :key="item.id" class="overflow-hidden rounded border border-zinc-800 bg-zinc-900/40">
                            <div class="relative flex aspect-square items-center justify-center bg-zinc-950/50">
                                <img :src="src(`platform/combo/${item.image}`)" :alt="item.name" class="h-24 w-24 object-contain" />
                                <span v-if="Number(item.ancient_opt) > 0" class="absolute left-2 top-2 rounded border border-blue-700/50 bg-blue-950/80 px-1.5 py-0.5 text-[9px] font-bold uppercase text-blue-400">Ancient</span>
                            </div>
                            <div class="space-y-3 border-t border-zinc-800/50 p-5">
                                <h3 class="truncate text-sm font-bold uppercase text-zinc-100">{{ item.name }}</h3>
                                <p class="flex justify-between text-xs text-zinc-500">Preço: <span class="font-bold text-zinc-200">{{ money(item.price) }} {{ coin?.name }}</span></p>
                                <button type="button" class="w-full rounded border border-zinc-800 bg-zinc-800/50 py-2 text-xs font-semibold text-zinc-300" @click="details = item">Ver Conteúdo</button>
                                <button v-if="logged" type="button" class="w-full rounded bg-zinc-200 py-2.5 text-xs font-bold uppercase tracking-widest text-zinc-900" @click="confirm = item">Comprar</button>
                                <p v-else class="rounded bg-zinc-800 py-2.5 text-center text-xs font-bold uppercase text-zinc-600">Bloqueado</p>
                            </div>
                        </article>
                    </template>
                    <p v-else class="col-span-full py-16 text-center text-sm italic text-zinc-500">Nenhum item encontrado nesta subcategoria.</p>
                </div>
                <Pager :source="items" />
            </div>
        </div>

        <div v-if="details" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/80 p-4" @click="details = null">
            <div class="max-h-[80vh] w-full max-w-lg overflow-auto rounded border border-zinc-800 bg-zinc-950 p-5" @click.stop>
                <h3 class="text-sm font-bold uppercase text-white">{{ details.name }}</h3>
                <ul class="mt-3 space-y-1 text-xs text-zinc-400">
                    <li>Level +{{ details.level || 0 }}</li>
                    <li v-if="details.luck">Luck</li>
                    <li v-if="details.skill">Skill</li>
                    <li v-if="details.aditional">{{ details.aditional }}</li>
                </ul>
                <div class="mt-4 space-y-2">
                    <div v-for="(piece, index) in rows(details.items)" :key="index" class="flex items-center gap-3 rounded border border-zinc-900 p-2">
                        <img :src="itemImage(piece.proto?.image)" alt="" class="h-10 w-10 object-contain" />
                        <div>
                            <p class="text-xs font-semibold text-zinc-200">{{ piece.proto?.name }}</p>
                            <p class="text-[11px] text-zinc-500">Qtd {{ piece.quantity || 1 }}{{ piece.excellent ? ' · Excellent' : '' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="confirm" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/80 p-4">
            <div class="w-full max-w-sm rounded border border-zinc-800 bg-zinc-950 p-5 text-center">
                <p class="text-sm text-zinc-300">Confirmar a compra de {{ confirm.name }}?</p>
                <div class="mt-4 flex justify-center gap-2">
                    <button type="button" class="rounded border border-zinc-800 px-4 py-2 text-xs" @click="confirm = null">Cancelar</button>
                    <button type="button" :disabled="form.processing" class="rounded bg-zinc-100 px-4 py-2 text-xs font-bold text-zinc-950" @click="buy">Confirmar</button>
                </div>
            </div>
        </div>
    </Section>
</template>
