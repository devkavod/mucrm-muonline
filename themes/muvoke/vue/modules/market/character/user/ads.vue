<script>
import AccountLayout from '@theme/layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import { money, portrait, rows } from '@theme/lib/list'

const props = defineProps(['characters', 'classes', 'columns'])

const list = computed(() => rows(props.characters))
const form = useForm({})

function classOf(ad) {
    const character = ad.character || {}

    return character.Class ?? character.class
}

function resetsOf(ad) {
    const character = ad.character || {}

    return props.columns?.resets ? character[props.columns.resets] ?? 0 : null
}

function remove(ad) {
    if (window.confirm(`Remover o anúncio de ${ad.character?.Name}?`)) {
        form.delete(route('plugins.market.character.delete', { id: ad.id }), { preserveScroll: true })
    }
}
</script>

<template>
    <Page
        title="Meus anúncios"
        description="Personagens que você colocou à venda."
        :crumbs="[{ label: 'Painel', href: route('user.panel') }, { label: 'Vender personagem', href: route('plugins.market.character.index') }]"
    >
        <ul v-if="list.length" class="space-y-3">
            <li v-for="ad in list" :key="ad.id" class="flex flex-col gap-4 rounded-2xl border border-zinc-800 bg-black/25 p-4 sm:flex-row sm:items-center">
                <img :src="portrait(ad.character?.Avatar)" alt="" class="h-16 w-16 shrink-0 rounded-xl border border-zinc-800 object-cover" />
                <div class="min-w-0 flex-1">
                    <p class="truncate font-display text-base font-extrabold text-white">{{ ad.character?.Name }}</p>
                    <p class="text-xs text-zinc-500">
                        {{ classes?.[classOf(ad)]?.name }}
                        <template v-if="resetsOf(ad) !== null"> · {{ money(resetsOf(ad)) }} resets</template>
                    </p>
                </div>
                <p class="font-display text-xl font-extrabold text-blue-400">{{ money(ad.price) }}</p>
                <button type="button" class="btn-danger btn-sm" :disabled="form.processing" @click="remove(ad)">Remover</button>
            </li>
        </ul>
        <p v-else class="empty">Você não tem personagens anunciados.</p>
    </Page>
</template>
