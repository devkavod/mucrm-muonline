<script setup>
import { computed, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import ItemTip from '@theme/components/ItemTip.vue'
import { bindTip } from '@theme/components/ItemTip.helpers'
import { slotFrame, slotStyle, vaultCells } from '@theme/components/Vault.js'
import { itemImage } from '@theme/lib/list'
import { priceSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

const props = defineProps(['vaultItems', 'vaultLines', 'coin'])

const lines = computed(() => Number(props.vaultLines || 15))
const cells = computed(() => vaultCells(props.vaultItems, lines.value))
const selected = ref(null)
const tip = ref(null)
const form = useForm({ hex: '', price: '' })

const coinName = computed(() => props.coin?.name || '')

function setTip(value) {
    tip.value = typeof value === 'function' ? value(tip.value) : value
}

function nameOf(item) {
    return item.display_name || item.name
}

function tipBindings(item) {
    const handlers = bindTip(setTip, item, nameOf(item))

    return Object.fromEntries(
        Object.entries(handlers).map(([key, handler]) => [key.startsWith('on') ? key.slice(2).toLowerCase() : key, handler]),
    )
}

function pick(item) {
    if (!item.active_market) return

    setTip(null)
    form.clearErrors()
    form.hex = item.hex
    form.price = ''
    selected.value = item
}

function close() {
    selected.value = null
}

function submit() {
    if (rejectInvalid(form, priceSchema)) return
    form.post(route('plugins.market.item.store'))
}
</script>

<template>
    <Page title="Vender Item" :back="route('user.panel')">
        <div class="flex justify-center">
            <Link :href="route('plugins.market.item.ads')" class="rounded border border-zinc-800 px-4 py-2 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:bg-zinc-900 hover:text-zinc-100">Meus Anúncios</Link>
        </div>
        <div class="mx-auto grid max-w-md grid-cols-8 gap-1 rounded border border-zinc-800 bg-zinc-900/50 p-4 shadow-2xl">
            <template v-for="cell in cells" :key="cell.key">
                <div
                    v-if="cell.item"
                    :class="['relative rounded border transition-colors', slotFrame(cell.item), cell.item.active_market ? 'hover:bg-zinc-900' : '']"
                    :style="slotStyle(cell.item)"
                >
                    <button
                        type="button"
                        :disabled="!cell.item.active_market"
                        :class="['flex h-full w-full items-center justify-center p-1', cell.item.active_market ? 'cursor-pointer' : 'cursor-not-allowed']"
                        v-on="tipBindings(cell.item)"
                        @click="pick(cell.item)"
                    >
                        <img :src="itemImage(cell.item.image)" :alt="nameOf(cell.item)" :class="['max-h-full max-w-full object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]', cell.item.active_market ? '' : 'opacity-50 grayscale']" />
                        <span v-if="cell.item.is_stackable && Number(cell.item.quantity) > 1" class="absolute -right-1 -bottom-1 z-10 rounded border border-zinc-900 bg-[#d4af37] px-1 py-0.5 text-[9px] leading-none font-black text-zinc-950">x{{ cell.item.quantity }}</span>
                    </button>
                </div>
                <div v-else class="relative flex aspect-square items-center justify-center rounded border border-zinc-800/40 bg-zinc-950/30">
                    <span class="font-mono text-[10px] text-zinc-800/80">+</span>
                </div>
            </template>
        </div>
        <div v-if="selected" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 p-4 backdrop-blur-sm" @click="close">
            <form class="w-full max-w-xs space-y-4 rounded border border-zinc-700 bg-zinc-900 p-6 shadow-2xl" @click.stop @submit.prevent="submit">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="relative flex size-12 items-center justify-center rounded border border-zinc-800 bg-zinc-950 p-1">
                            <img :src="itemImage(selected.image)" alt="" class="h-full w-full object-contain" />
                        </div>
                        <div>
                            <h3 class="text-xs leading-tight font-bold text-zinc-100">{{ nameOf(selected) }}</h3>
                            <p class="mt-0.5 text-[10px] text-zinc-500">Definir preço de venda{{ coinName ? ` em ${coinName}` : '' }}</p>
                        </div>
                    </div>
                    <button type="button" class="text-sm text-zinc-500 hover:text-zinc-300" @click="close">×</button>
                </div>
                <label class="block">
                    <span class="mb-1 block text-[10px] font-black uppercase text-zinc-500">Preço do Item</span>
                    <input v-model="form.price" placeholder="0" class="w-full rounded border border-zinc-800 bg-zinc-950 px-3 py-2 text-sm text-zinc-100" />
                </label>
                <span v-if="form.errors.price" class="block text-[11px] text-rose-400">{{ form.errors.price }}</span>
                <button type="submit" :disabled="form.processing" class="w-full rounded bg-zinc-100 py-2.5 text-xs font-bold uppercase tracking-widest text-zinc-950 hover:bg-zinc-200">Colocar à Venda</button>
            </form>
        </div>
        <ItemTip :tip="tip" :image="itemImage(tip?.item?.image)" />
    </Page>
</template>
