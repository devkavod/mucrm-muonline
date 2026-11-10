<script setup>
import { computed, ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import PageHeader from '@theme/components/PageHeader.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import Modal from '@theme/components/Modal.vue'
import ItemTip from '@theme/components/ItemTip.vue'
import { bindTip, fenrirTone, itemFlags } from '@theme/components/ItemTip.helpers'
import { itemImage, itemName, money, rows } from '@theme/lib/list'
import { openLogin } from '@theme/lib/login'

const props = defineProps(['items', 'coin', 'categories', 'fenrir_labels', 'filters'])

const page = usePage()
const list = computed(() => rows(props.items))
const sections = computed(() => (props.categories && typeof props.categories === 'object' ? Object.entries(props.categories) : []))
const tip = ref(null)
const chosen = ref(null)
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

    return flags.fenrir ? fenrirTone(flags.fenrirType) : flags.ancient ? 'text-yellow-500' : flags.excellent ? 'text-sky-400' : 'text-zinc-100'
}

function borderOf(item) {
    const flags = itemFlags(item)

    return flags.fenrir ? 'border-orange-900/60' : flags.ancient ? 'border-yellow-900/60' : flags.excellent ? 'border-sky-900/60' : 'border-zinc-800'
}

function glowOf(item) {
    const flags = itemFlags(item)

    return flags.fenrir ? 'bg-orange-500/10' : flags.ancient ? 'bg-yellow-500/10' : flags.excellent ? 'bg-sky-500/10' : 'bg-blue-500/5'
}

function ask(item) {
    if (!logged.value) {
        openLogin()

        return
    }

    setTip(null)
    chosen.value = item
}

function buy() {
    if (!chosen.value) {
        return
    }

    form.post(route('plugins.market.item.buy', { id: chosen.value.id }), {
        onFinish: () => {
            chosen.value = null
        },
    })
}
</script>

<template>
    <PageHeader eyebrow="Mercado" title="Mercado de" gold="itens" subtitle="Itens anunciados pelos próprios jogadores. Passe o mouse para ver os detalhes." />

    <section class="card overflow-hidden">
        <FilterForm :action="route('plugins.market.item')">
            <div class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_220px_200px_auto]">
                <input name="search" :value="filters?.search || ''" placeholder="Buscar item..." class="input" />
                <select name="section" :value="filters?.section || ''" class="input">
                    <option value="">Todas as categorias</option>
                    <option v-for="[id, name] in sections" :key="id" :value="id">{{ name }}</option>
                </select>
                <select name="order" :value="filters?.order || 'price_asc'" class="input">
                    <option value="price_asc">Menor preço</option>
                    <option value="price_desc">Maior preço</option>
                </select>
                <button type="submit">Buscar</button>
            </div>
        </FilterForm>

        <div v-if="list.length" class="grid grid-cols-2 gap-4 p-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
            <article v-for="item in list" :key="item.id" :class="['flex flex-col rounded-2xl border bg-black/25 p-4 transition-colors hover:bg-zinc-900/60', borderOf(item)]">
                <div class="relative mx-auto my-2 cursor-help" v-on="tipBindings(item)">
                    <div :class="['absolute inset-0 rounded-full blur-lg', glowOf(item)]" />
                    <img :src="itemImage(item.proto?.image)" :alt="nameOf(item)" class="relative h-16 w-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)]" />
                    <span
                        v-if="itemFlags(item).stackable && itemFlags(item).quantity > 1"
                        class="absolute -right-1 -top-1 rounded border border-zinc-900 bg-blue-400 px-1.5 py-0.5 text-[9px] font-bold text-[#2a0c00]"
                    >x{{ itemFlags(item).quantity }}</span>
                </div>
                <p :class="['mt-2 line-clamp-2 text-center text-sm font-semibold', toneOf(item)]">{{ nameOf(item) }}</p>
                <p class="mt-1 text-center text-[11px] text-zinc-500">{{ categories?.[item.proto?.section] || 'Outro' }}</p>
                <div class="mt-auto pt-4">
                    <p class="text-center font-display text-base font-extrabold text-white">{{ money(item.price) }} <span class="text-[11px] font-bold text-blue-400">{{ coinName }}</span></p>
                    <button type="button" class="btn-ghost btn-sm mt-2 w-full" @click="ask(item)">Comprar</button>
                </div>
            </article>
        </div>
        <div v-else class="p-4"><p class="empty">Nenhum item encontrado no mercado.</p></div>

        <div class="px-4 pb-5"><Pager :source="items" /></div>
    </section>

    <Modal :open="Boolean(chosen)" title="Confirmar compra" width="max-w-sm" @close="chosen = null">
        <div v-if="chosen" class="space-y-5 p-6 text-center">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl border border-zinc-800 bg-black/40 p-2">
                <img :src="itemImage(chosen.proto?.image)" alt="" class="h-full w-full object-contain" />
            </div>
            <p class="text-sm text-zinc-300">
                Comprar <strong :class="toneOf(chosen)">{{ nameOf(chosen) }}</strong> por
                <strong class="text-white">{{ money(chosen.price) }} {{ coinName }}</strong>?
            </p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" class="btn-soft" @click="chosen = null">Cancelar</button>
                <button type="button" class="btn-primary" :disabled="form.processing" @click="buy">{{ form.processing ? 'Comprando...' : 'Confirmar' }}</button>
            </div>
        </div>
    </Modal>

    <ItemTip :tip="tip" :image="itemImage(tip?.item?.proto?.image)" />
</template>
