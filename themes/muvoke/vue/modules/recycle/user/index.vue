<script>
import AccountLayout from '@theme/layouts/Account.vue'

export default { layout: AccountLayout }
</script>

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
        'relative flex items-center justify-center rounded-md border bg-zinc-950/80 p-1 transition-all',
        can ? 'cursor-pointer border-emerald-700/60 hover:border-emerald-400' : 'cursor-not-allowed border-zinc-800 opacity-50',
        item.is_ancient ? 'bg-yellow-950/10' : item.is_excellent ? 'bg-sky-950/20' : '',
        active ? 'ring-2 ring-inset ring-emerald-400' : '',
    ]
}

function submit() {
    if (!selected.value.length) return

    form.transform(() => ({ hexes: selected.value }))
    form.post(route('plugins.recycle.process'))
}
</script>

<template>
    <Page title="Reciclar itens" description="Troque itens do baú por moedas. Selecione os itens elegíveis e confirme." :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <p v-if="blocked" class="rounded-2xl border border-blood-500/40 bg-blood-950/50 px-5 py-4 text-center text-sm font-semibold text-blood-200">
            Saia do jogo (desconecte a conta) para reciclar itens.
        </p>

        <div v-else class="grid items-start gap-6 lg:grid-cols-[minmax(0,28rem)_1fr]">
            <div class="grid grid-cols-8 gap-1 rounded-2xl border border-zinc-800 bg-black/40 p-3 shadow-[inset_0_0_30px_rgba(0,0,0,0.6)]">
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
                    <span v-if="selected.includes(cell.item.hex)" class="absolute right-0.5 top-0.5 rounded-full bg-emerald-500 px-1 text-[9px] font-black text-zinc-950">✓</span>
                    <span v-if="cell.item.is_stackable && Number(cell.item.quantity) > 1" class="absolute -bottom-1 -right-1 z-10 rounded border border-zinc-900 bg-blue-400 px-1 py-0.5 text-[9px] font-black leading-none text-[#2a0c00]">x{{ cell.item.quantity }}</span>
                </button>
            </div>

            <div class="space-y-4 lg:sticky lg:top-24">
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-3">
                        <p class="text-xs text-zinc-500">Selecionados</p>
                        <p class="mt-0.5 font-display text-2xl font-extrabold text-white">{{ selected.length }}</p>
                    </div>
                    <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/5 px-4 py-3">
                        <p class="text-xs text-zinc-500">Você recebe</p>
                        <p class="mt-0.5 font-display text-base font-extrabold text-emerald-400">{{ summary || '—' }}</p>
                    </div>
                </div>
                <button type="button" class="btn-primary btn-lg w-full" :disabled="form.processing || !selected.length" @click="submit">
                    {{ form.processing ? 'Reciclando...' : selected.length ? `Reciclar ${selected.length} ${selected.length === 1 ? 'item' : 'itens'}` : 'Selecione os itens' }}
                </button>
                <button v-if="selected.length" type="button" class="btn-soft btn-sm w-full" @click="selected = []">Limpar seleção</button>
                <p class="text-xs leading-relaxed text-zinc-500">
                    Só podem ser selecionados itens que se encaixam em uma regra de reciclagem ativa e cumprem level e atributos exigidos.
                    Passe o mouse sobre o item para ver a recompensa ou o motivo do bloqueio.
                </p>
            </div>
        </div>
        <ItemTip :tip="tip" :image="itemImage(tip?.item?.image)" />
    </Page>
</template>
