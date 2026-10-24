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

    return props.columns?.resets ? ` · ${character[props.columns.resets] ?? 0} resets` : ''
}

function remove(ad) {
    form.delete(route('plugins.market.character.delete', { id: ad.id }))
}
</script>

<template>
    <Page title="Meus Anúncios" :back="route('plugins.market.character.index')">
        <div class="space-y-3">
            <template v-if="list.length">
                <article v-for="ad in list" :key="ad.id" class="flex flex-col items-center justify-between gap-4 rounded border border-zinc-800 bg-zinc-950 p-4 sm:flex-row">
                    <div class="flex items-center gap-3">
                        <img :src="portrait(ad.character?.Avatar)" alt="" class="h-16 w-16 object-contain" />
                        <div>
                            <h2 class="font-bold text-zinc-100">{{ ad.character?.Name }}</h2>
                            <p class="text-xs text-zinc-400">{{ classes?.[classOf(ad)]?.name }}</p>
                            <p class="text-sm text-white">{{ money(ad.price) }}{{ resetsOf(ad) }}</p>
                        </div>
                    </div>
                    <button type="button" :disabled="form.processing" @click="remove(ad)">Remover</button>
                </article>
            </template>
            <p v-else class="py-12 text-center text-sm text-zinc-500">Você não tem personagens anunciados.</p>
        </div>
    </Page>
</template>
