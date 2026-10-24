<script setup>
import { computed, ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import Section from '@theme/components/Section.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import ItemTip from '@theme/components/ItemTip.vue'
import { bindTip, fenrirTone, itemFlags } from '@theme/components/ItemTip.helpers'
import { itemImage, itemName, money, rows } from '@theme/lib/list'

const props = defineProps(['items', 'coin', 'categories', 'fenrir_labels', 'filters'])

const page = usePage()
const list = computed(() => rows(props.items))
const sections = computed(() => (props.categories && typeof props.categories === 'object' ? Object.entries(props.categories) : []))
const tip = ref(null)
const openId = ref(null)
const form = useForm({})

const logged = computed(() => Boolean(page.props.auth?.user))
const coinName = computed(() => props.coin?.name || props.coin)

function setTip(value) {
    tip.value = typeof value === 'function' ? value(tip.value) : value
}

function tipBindings(item) {
    const handlers = bindTip(setTip, item, nameOf(item))

    return Object.fromEntries(
        Object.entries(handlers).map(([key, handler]) => [key.startsWith('on') ? key.slice(2).toLowerCase() : key, handler]),
    )
}

function nameOf(item) {
    return item.display_name || itemName(item, props.fenrir_labels)
}

function toneOf(item) {
    const flags = itemFlags(item)

    return flags.fenrir ? fenrirTone(flags.fenrirType) : flags.ancient ? 'text-yellow-500' : flags.excellent ? 'text-blue-400' : 'text-zinc-200'
}

function borderOf(item) {
    const flags = itemFlags(item)

    return flags.fenrir ? 'border-orange-900/50' : flags.ancient ? 'border-yellow-900/50' : flags.excellent ? 'border-blue-900/50' : 'border-zinc-800'
}

function glowOf(item) {
    const flags = itemFlags(item)

    return flags.fenrir ? 'bg-orange-500/10' : flags.ancient ? 'bg-yellow-500/10' : flags.excellent ? 'bg-blue-500/10' : 'bg-green-500/5'
}

function ask(item) {
    setTip(null)
    openId.value = item.id
}

function buy(item) {
    form.post(route('plugins.market.item.buy', { id: item.id }))
}
</script>

<template>
    <Section title="Mercado de Itens">
        <FilterForm :action="route('plugins.market.item')">
            <div class="grid grid-cols-1 gap-2 px-4 py-4 sm:grid-cols-2 lg:grid-cols-4">
                <input name="search" :value="filters?.search || ''" placeholder="Buscar..." class="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-white placeholder:text-zinc-500" />
                <select name="section" :value="filters?.section || ''" class="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-zinc-300">
                    <option value="">Todas as Categorias</option>
                    <option v-for="[id, name] in sections" :key="id" :value="id">{{ name }}</option>
                </select>
                <select name="order" :value="filters?.order || 'price_asc'" class="rounded border border-zinc-900 bg-zinc-900/90 px-3 py-2 text-xs text-zinc-300">
                    <option value="price_asc">Preço: Crescente</option>
                    <option value="price_desc">Preço: Decrescente</option>
                </select>
                <button type="submit">Buscar</button>
            </div>
        </FilterForm>
        <div class="grid grid-cols-2 gap-3 p-4 sm:grid-cols-3 lg:grid-cols-4">
            <template v-if="list.length">
                <article v-for="item in list" :key="item.id" :class="['relative flex flex-col justify-between rounded border bg-zinc-900 p-3', borderOf(item)]">
                    <div class="flex flex-col items-center">
                        <div class="relative my-2 cursor-help" v-on="tipBindings(item)">
                            <div :class="['absolute inset-0 rounded-full blur-lg', glowOf(item)]" />
                            <img :src="itemImage(item.proto?.image)" :alt="nameOf(item)" class="relative h-16 w-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)]" />
                            <span
                                v-if="itemFlags(item).stackable && itemFlags(item).quantity > 1"
                                class="absolute -top-1 -right-1 rounded border border-zinc-900 bg-[#d4af37] px-1.5 py-0.5 text-[9px] font-bold text-zinc-950"
                            >x{{ itemFlags(item).quantity }}</span>
                        </div>
                        <h2 :class="['line-clamp-2 w-full text-center text-xs font-bold tracking-tight', toneOf(item)]">{{ nameOf(item) }}</h2>
                        <span class="mt-1.5 inline-block rounded-full border border-zinc-800/80 bg-zinc-950 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-zinc-500">{{ categories?.[item.proto?.section] || 'Outro' }}</span>
                    </div>
                    <div class="mt-3 border-t border-zinc-800/60 pt-2 text-center">
                        <p class="text-xs font-bold tracking-tight text-zinc-100">{{ money(item.price) }} <span class="text-[10px] font-normal uppercase text-zinc-500">{{ coinName }}</span></p>
                        <button
                            v-if="logged"
                            type="button"
                            class="mt-2 w-full rounded bg-zinc-100 py-1.5 text-[11px] font-bold uppercase tracking-wider text-zinc-950 shadow hover:bg-zinc-200"
                            @click="ask(item)"
                        >Comprar</button>
                        <p v-else class="mt-2 w-full rounded bg-zinc-800/60 py-1.5 text-center text-[10px] font-bold uppercase text-zinc-500">Deslogado</p>
                    </div>
                    <div v-if="openId === item.id" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm" @click="openId = null">
                        <div class="w-full max-w-sm rounded border border-zinc-800 bg-zinc-900 p-6 text-center shadow-2xl" @click.stop>
                            <div class="mx-auto mb-3 flex size-16 items-center justify-center rounded border border-zinc-800 bg-zinc-950 p-2">
                                <img :src="itemImage(item.proto?.image)" alt="" class="h-full w-full object-contain" />
                            </div>
                            <h3 class="mb-1 text-base font-bold text-zinc-100">Confirmar Compra</h3>
                            <p class="mb-4 text-xs text-zinc-400">Deseja realmente comprar o item <strong class="text-zinc-200">{{ nameOf(item) }}</strong> por <strong class="text-zinc-100">{{ money(item.price) }} {{ coinName }}</strong>?</p>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" class="rounded bg-zinc-800 py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-300 hover:bg-zinc-700" @click="openId = null">Cancelar</button>
                                <button type="button" :disabled="form.processing" class="rounded bg-emerald-600 py-2.5 text-xs font-bold uppercase tracking-wider text-white hover:bg-emerald-500" @click="buy(item)">Confirmar</button>
                            </div>
                        </div>
                    </div>
                </article>
            </template>
            <p v-else class="col-span-full rounded border border-zinc-800 bg-zinc-900 py-12 text-center text-sm text-zinc-500">Nenhum item encontrado no mercado no momento.</p>
        </div>
        <div class="px-4 pb-4"><Pager :source="items" /></div>
        <ItemTip :tip="tip" :image="itemImage(tip?.item?.proto?.image)" />
    </Section>
</template>
