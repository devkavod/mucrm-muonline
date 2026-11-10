<script>
import AccountLayout from '@theme/layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import ItemTip from '@theme/components/ItemTip.vue'
import { bindTip, fenrirTone, itemFlags } from '@theme/components/ItemTip.helpers'
import { itemImage, itemName, money, rows } from '@theme/lib/list'

const props = defineProps(['items', 'coin'])

const list = computed(() => rows(props.items))
const tip = ref(null)
const form = useForm({})

function setTip(value) {
    tip.value = typeof value === 'function' ? value(tip.value) : value
}

function tipBindings(item, name) {
    const handlers = bindTip(setTip, item, name)

    return Object.fromEntries(
        Object.entries(handlers).map(([key, handler]) => [key.startsWith('on') ? key.slice(2).toLowerCase() : key, handler]),
    )
}

function nameOf(item) {
    return item.display_name || itemName(item)
}

function toneOf(item) {
    const flags = itemFlags(item)

    return flags.fenrir ? fenrirTone(flags.fenrirType) : flags.ancient ? 'text-yellow-500' : flags.excellent ? 'text-sky-400' : 'text-zinc-100'
}

function glowOf(item) {
    const flags = itemFlags(item)

    return flags.fenrir ? 'bg-orange-500/10' : flags.ancient ? 'bg-yellow-500/10' : flags.excellent ? 'bg-sky-500/10' : 'bg-zinc-100/5'
}

function remove(item) {
    if (window.confirm(`Remover o anúncio de ${nameOf(item)}?`)) {
        form.delete(route('plugins.market.item.delete', { id: item.id }), { preserveScroll: true })
    }
}
</script>

<template>
    <Page
        title="Meus anúncios"
        description="Itens que você colocou à venda."
        :crumbs="[{ label: 'Painel', href: route('user.panel') }, { label: 'Vender item', href: route('plugins.market.item.index') }]"
    >
        <div v-if="list.length" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            <article
                v-for="item in list"
                :key="item.id"
                :class="['flex flex-col items-center rounded-2xl border bg-black/25 p-5 text-center', itemFlags(item).fenrir ? 'border-orange-900/60' : 'border-zinc-800']"
            >
                <div class="relative cursor-help" v-on="tipBindings(item, nameOf(item))">
                    <div :class="['absolute inset-0 rounded-full blur-xl', glowOf(item)]" />
                    <img :src="itemImage(item.proto?.image)" :alt="nameOf(item)" class="relative h-16 w-16 object-contain drop-shadow-lg" />
                    <span
                        v-if="itemFlags(item).stackable && itemFlags(item).quantity > 1"
                        class="absolute -right-1 -top-1 z-10 rounded border border-zinc-900 bg-blue-400 px-1 py-0.5 text-[9px] font-black text-[#2a0c00]"
                    >x{{ itemFlags(item).quantity }}</span>
                </div>
                <p :class="['mt-3 font-semibold', toneOf(item)]">{{ nameOf(item) }}</p>
                <p class="mt-1 font-display text-lg font-extrabold text-white">{{ money(item.price) }} <span class="text-xs font-bold text-blue-400">{{ coin }}</span></p>
                <button type="button" class="btn-danger btn-sm mt-4 w-full" :disabled="form.processing" @click="remove(item)">Remover</button>
            </article>
        </div>
        <p v-else class="empty">Você não tem itens anunciados.</p>
        <ItemTip :tip="tip" :image="itemImage(tip?.item?.proto?.image)" />
    </Page>
</template>
