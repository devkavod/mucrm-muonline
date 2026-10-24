<script setup>
import { computed, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import ItemTip from '@theme/components/ItemTip.vue'
import { bindTip } from '@theme/components/ItemTip.helpers'
import { slotStyle, vaultCells } from '@theme/components/Vault.js'
import { itemImage, money } from '@theme/lib/list'

const props = defineProps(['blocked', 'vaultItems', 'vaultLines'])

const selected = ref([])
const tip = ref(null)
const form = useForm({ hexes: [] })

const lines = computed(() => Number(props.vaultLines || 15))
const cells = computed(() => vaultCells(props.vaultItems, lines.value, { empties: false }))

const summary = computed(() => {
    const totals = {}

    selected.value.forEach((hex) => {
        const item = find(props.vaultItems, hex)

        if (!item) return

        const name = item.recycle_coin_name || 'Moedas'

        totals[name] = (totals[name] || 0) + Number(item.recycle_reward || 0)
    })

    return Object.entries(totals).map(([name, value]) => `${money(value)} ${name}`).join(' + ')
})

function find(vault, hex) {
    const rowsList = vault && typeof vault === 'object' ? Object.values(vault) : []

    for (const line of rowsList) {
        const columns = line && typeof line === 'object' ? Object.values(line) : []
        const match = columns.find((item) => item?.hex === hex)

        if (match) return match
    }

    return null
}

function setTip(value) {
    tip.value = typeof value === 'function' ? value(tip.value) : value
}

function noteOf(item) {
    return item.recycle_valid
        ? `Reciclar: +${money(item.recycle_reward)} ${item.recycle_coin_name || ''}`
        : (item.recycle_reason || 'Item não elegível para reciclagem.')
}

function tipBindings(item) {
    const handlers = bindTip(setTip, item, item.display_name || item.name, noteOf(item))

    return Object.fromEntries(
        Object.entries(handlers).map(([key, handler]) => [key.startsWith('on') ? key.slice(2).toLowerCase() : key, handler]),
    )
}

function toggle(item) {
    if (!item?.recycle_valid || !item.hex) return

    selected.value = selected.value.includes(item.hex)
        ? selected.value.filter((hex) => hex !== item.hex)
        : [...selected.value, item.hex]
}

function cellClass(item) {
    const can = Boolean(item.recycle_valid)
    const active = selected.value.includes(item.hex)

    return [
        'relative flex items-center justify-center rounded border bg-zinc-950/80 p-1 transition-all',
        can ? 'cursor-pointer border-emerald-700/60 hover:border-emerald-500' : 'cursor-not-allowed border-zinc-800 opacity-60',
        item.is_ancient ? 'bg-yellow-950/10' : item.is_excellent ? 'bg-blue-950/20' : '',
        active ? 'ring-2 ring-emerald-400 ring-inset' : '',
    ]
}

function submit() {
    if (!selected.value.length) return

    form.transform(() => ({ hexes: selected.value }))
    form.post(route('plugins.recycle.process'))
}
</script>

<template>
    <Page title="Reciclar Itens" :back="route('user.panel')">
        <p v-if="blocked" class="mx-auto max-w-md rounded border border-yellow-800 bg-yellow-500/10 p-4 text-center text-sm font-semibold text-yellow-100">Você precisa deslogar sua conta no jogo para reciclar itens!</p>
        <div v-else class="mx-auto max-w-md space-y-4">
            <div class="flex items-center justify-between gap-4 rounded border border-zinc-800 bg-zinc-900/60 p-4">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500">Selecionados</p>
                    <p class="text-lg font-bold text-zinc-100">{{ selected.length }}</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] font-black uppercase tracking-widest text-zinc-500">Total a receber</p>
                    <p class="text-sm font-bold text-emerald-400">{{ summary || '—' }}</p>
                </div>
            </div>
            <form @submit.prevent="submit">
                <div class="grid grid-cols-8 gap-1 rounded border border-zinc-800 bg-zinc-900/50 p-2 shadow-2xl">
                    <button
                        v-for="cell in cells"
                        :key="cell.key"
                        type="button"
                        :style="slotStyle(cell.item)"
                        :class="cellClass(cell.item)"
                        v-on="tipBindings(cell.item)"
                        @click="toggle(cell.item)"
                    >
                        <img :src="itemImage(cell.item.image)" :alt="cell.item.name || ''" :class="['max-h-full max-w-full object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]', cell.item.recycle_valid ? '' : 'grayscale']" />
                        <span v-if="selected.includes(cell.item.hex)" class="absolute top-0.5 right-0.5 rounded-full bg-emerald-500 px-1 text-[9px] font-black text-zinc-950">✓</span>
                        <span v-if="cell.item.is_stackable && Number(cell.item.quantity) > 1" class="absolute -right-1 -bottom-1 z-10 rounded border border-zinc-900 bg-[#d4af37] px-1 py-0.5 text-[9px] leading-none font-black text-zinc-950">x{{ cell.item.quantity }}</span>
                        <span v-if="!cell.item.recycle_valid" class="absolute inset-x-0 bottom-1 text-center text-[8px] font-bold uppercase text-red-400/90">Bloqueado</span>
                    </button>
                </div>
                <button
                    type="submit"
                    :disabled="form.processing || !selected.length"
                    class="mt-4 w-full rounded bg-emerald-600 py-3 text-xs font-bold uppercase tracking-widest text-white hover:bg-emerald-500 disabled:cursor-not-allowed disabled:opacity-40"
                >Reciclar itens selecionados</button>
            </form>
            <p class="text-center text-[10px] leading-relaxed text-zinc-600">Apenas itens que correspondem a uma regra ativa e cumprem level e atributos permitidos podem ser selecionados.</p>
        </div>
        <ItemTip :tip="tip" :image="itemImage(tip?.item?.image)" />
    </Page>
</template>
