<script setup>
import { ref } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import SectionTitle from '../SectionTitle.vue'
import ItemTip from '../ItemTip.vue'
import { bindTip, fenrirTone, itemFlags } from '../ItemTip.helpers'
import { itemImage, itemName, money } from '../../lib/list'
import { openLogin } from '../../lib/login'

const props = defineProps({
    items: { type: Array, default: () => [] },
    coin: { type: String, default: '' },
    sections: { type: [Object, Array], default: () => ({}) },
    fenrirLabels: { type: [Object, Array], default: () => ({}) },
})

const page = usePage()
const form = useForm({})
const tip = ref(null)

function buy(item) {
    if (!page.props.auth?.user) {
        openLogin()

        return
    }

    if (form.processing) {
        return
    }

    form.post(route('plugins.market.item.buy', { id: item.id }))
}

function border(item) {
    const flags = itemFlags(item)

    if (flags.fenrir) {
        return 'border-orange-900/60'
    }

    if (flags.ancient) {
        return 'border-yellow-900/60'
    }

    if (flags.excellent) {
        return 'border-blue-800/60'
    }

    return 'border-zinc-800'
}

function tone(item) {
    const flags = itemFlags(item)

    if (flags.fenrir) {
        return fenrirTone(flags.fenrirType)
    }

    if (flags.ancient) {
        return 'text-yellow-500'
    }

    if (flags.excellent) {
        return 'text-emerald-400'
    }

    return 'text-zinc-100'
}

function setTip(value) {
    tip.value = typeof value === 'function' ? value(tip.value) : value
}

function tipBindings(item) {
    const handlers = bindTip(setTip, item, itemName(item, props.fenrirLabels))

    return Object.fromEntries(
        Object.entries(handlers).map(([key, handler]) => [key.startsWith('on') ? key.slice(2).toLowerCase() : key, handler]),
    )
}
</script>

<template>
    <section id="mercado" class="mx-auto max-w-[1400px] scroll-mt-32 px-4 py-14 sm:px-6">
        <SectionTitle title="Mercado de" gold="itens" subtitle="Itens anunciados pelos próprios jogadores. Passe o mouse para ver os detalhes.">
            <Link :href="route('plugins.market.item')" class="link-more mt-4">Ver mercado completo ›</Link>
        </SectionTitle>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            <article
                v-for="item in items"
                :key="item.id"
                :class="['flex flex-col rounded-2xl border bg-panel p-4 transition-colors hover:bg-zinc-900/60', border(item)]"
            >
                <div class="flex h-24 items-center justify-center rounded-xl bg-[radial-gradient(circle,rgba(245,158,11,0.10),transparent_70%)]">
                    <img :src="itemImage(item.proto?.image)" :alt="itemName(item, fenrirLabels)" class="max-h-20 max-w-20 cursor-help object-contain" v-on="tipBindings(item)" />
                </div>

                <h3 :class="['mt-4 line-clamp-1 text-sm font-semibold', tone(item)]">{{ itemName(item, fenrirLabels) }}</h3>
                <p class="mt-1 text-[11px] text-zinc-500">{{ sections?.[item.proto?.section] || 'Outro' }}</p>

                <button
                    type="button"
                    class="btn-ghost btn-sm mt-4 w-full"
                    :disabled="form.processing"
                    :title="page.props.auth?.user ? 'Comprar' : 'Entre na sua conta para comprar'"
                    @click="buy(item)"
                >
                    {{ money(item.price) }}
                    <span class="text-blue-400">{{ coin }}</span>
                </button>
            </article>
        </div>

        <ItemTip :tip="tip" :image="itemImage(tip?.item?.proto?.image)" />
    </section>
</template>
