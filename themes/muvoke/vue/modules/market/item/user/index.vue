<script>
import AccountLayout from '@theme/layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import Modal from '@theme/components/Modal.vue'
import Field from '@theme/components/Field.vue'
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
    <Page title="Vender item" description="Clique em um item do baú para definir o preço e anunciar." :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <template #actions>
            <Link :href="route('plugins.market.item.ads')" class="btn-ghost btn-sm">Meus anúncios</Link>
        </template>

        <div class="mx-auto w-full max-w-md">
            <div class="grid grid-cols-8 gap-1 rounded-2xl border border-zinc-800 bg-black/40 p-3 shadow-[inset_0_0_30px_rgba(0,0,0,0.6)]">
                <template v-for="cell in cells" :key="cell.key">
                    <div
                        v-if="cell.item"
                        :class="['relative rounded-md border transition-colors', slotFrame(cell.item), cell.item.active_market ? 'hover:border-blue-400/70 hover:bg-zinc-900' : '']"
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
                            <span v-if="cell.item.is_stackable && Number(cell.item.quantity) > 1" class="absolute -bottom-1 -right-1 z-10 rounded border border-zinc-900 bg-blue-400 px-1 py-0.5 text-[9px] font-black leading-none text-[#2a0c00]">x{{ cell.item.quantity }}</span>
                        </button>
                    </div>
                    <div v-else class="aspect-square rounded-md border border-zinc-800/40 bg-zinc-950/40" />
                </template>
            </div>
            <p class="mt-3 text-center text-xs text-zinc-500">Itens em cinza não podem ser vendidos no mercado.</p>
        </div>

        <Modal :open="Boolean(selected)" title="Vender item" width="max-w-sm" @close="close">
            <form v-if="selected" class="space-y-4 p-6" novalidate @submit.prevent="submit">
                <div class="flex items-center gap-3">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-zinc-800 bg-black/40 p-1.5">
                        <img :src="itemImage(selected.image)" alt="" class="h-full w-full object-contain" />
                    </div>
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-white">{{ nameOf(selected) }}</p>
                        <p class="text-xs text-zinc-500">Preço de venda{{ coinName ? ` em ${coinName}` : '' }}</p>
                    </div>
                </div>
                <Field label="Preço" name="price" :error="form.errors.price">
                    <input v-model="form.price" inputmode="numeric" placeholder="0" />
                </Field>
                <button type="submit" class="w-full" :disabled="form.processing">{{ form.processing ? 'Anunciando...' : 'Colocar à venda' }}</button>
            </form>
        </Modal>

        <ItemTip :tip="tip" :image="itemImage(tip?.item?.image)" />
    </Page>
</template>
