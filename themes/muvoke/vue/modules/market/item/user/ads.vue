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

    return flags.fenrir ? fenrirTone(flags.fenrirType) : flags.ancient ? 'text-yellow-500' : flags.excellent ? 'text-blue-400' : 'text-zinc-100'
}

function glowOf(item) {
    const flags = itemFlags(item)

    return flags.fenrir ? 'bg-orange-500/10' : flags.ancient ? 'bg-yellow-500/10' : flags.excellent ? 'bg-blue-500/10' : 'bg-zinc-100/5'
}

function remove(item) {
    form.delete(route('plugins.market.item.delete', { id: item.id }))
}
</script>

<template>
    <Page title="Meus Anúncios" :back="route('plugins.market.item.index')">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <template v-if="list.length">
                <article
                    v-for="item in list"
                    :key="item.id"
                    :class="['flex flex-col rounded border bg-zinc-900 p-6', itemFlags(item).fenrir ? 'border-orange-900/50' : 'border-zinc-800']"
                >
                    <div class="mb-4 flex flex-col items-center">
                        <div class="relative mb-3 cursor-help" v-on="tipBindings(item, nameOf(item))">
                            <div :class="['absolute inset-0 rounded-full blur-xl', glowOf(item)]" />
                            <img :src="itemImage(item.proto?.image)" :alt="nameOf(item)" class="relative h-16 w-16 object-contain drop-shadow-lg" />
                            <span
                                v-if="itemFlags(item).stackable && itemFlags(item).quantity > 1"
                                class="absolute -top-1 -right-1 z-10 rounded border border-zinc-900 bg-[#d4af37] px-1 py-0.5 text-[9px] font-black text-zinc-950"
                            >x{{ itemFlags(item).quantity }}</span>
                        </div>
                        <h2 :class="['text-center font-semibold tracking-tight', toneOf(item)]">{{ nameOf(item) }}</h2>
                    </div>
                    <p class="text-center text-sm text-zinc-300">{{ money(item.price) }} <span class="text-xs uppercase text-zinc-500">{{ coin }}</span></p>
                    <button
                        type="button"
                        :disabled="form.processing"
                        class="mt-4 w-full rounded border border-zinc-700 bg-zinc-800 py-2 text-xs font-bold uppercase tracking-widest text-zinc-100 hover:bg-zinc-700"
                        @click="remove(item)"
                    >Remover</button>
                </article>
            </template>
            <p v-else class="col-span-full py-12 text-center text-sm text-zinc-500">Você não tem itens anunciados.</p>
        </div>
        <ItemTip :tip="tip" :image="itemImage(tip?.item?.proto?.image)" />
    </Page>
</template>
