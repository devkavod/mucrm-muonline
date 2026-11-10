<script setup>
import { computed, reactive, ref } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import PageHeader from '@theme/components/PageHeader.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import Modal from '@theme/components/Modal.vue'
import { money, portrait, rows } from '@theme/lib/list'
import { openLogin } from '@theme/lib/login'

const props = defineProps(['characters', 'coin', 'classes', 'columns', 'filters'])

const page = usePage()
const list = computed(() => rows(props.characters))
const form = useForm({})
const open = reactive({})
const chosen = ref(null)

const logged = computed(() => Boolean(page.props.auth?.user))
const coinName = computed(() => props.coin?.name || props.coin)

function classOf(ad) {
    const character = ad.character || {}

    return character.Class ?? character.class
}

function stats(ad) {
    const character = ad.character || {}

    return [
        ['Força', character.Strength],
        ['Agilidade', character.Dexterity],
        ['Vitalidade', character.Vitality],
        ['Energia', character.Energy],
        [64, 65].includes(Number(classOf(ad))) ? ['Comando', character.Leadership] : null,
    ].filter(Boolean)
}

function extra(ad) {
    const character = ad.character || {}
    const columns = props.columns || {}

    return [
        ['Resets', columns.resets ? character[columns.resets] : null],
        ['Master resets', columns.mresets ? character[columns.mresets] : null],
        ['PK', columns.pk ? character[columns.pk] : null],
        ['Herói', columns.hero ? character[columns.hero] : null],
    ].filter(([, value]) => value !== null && value !== undefined)
}

function ask(ad) {
    if (!logged.value) {
        openLogin()

        return
    }

    chosen.value = ad
}

function buy() {
    if (!chosen.value) {
        return
    }

    form.post(route('plugins.market.character.buy', { id: chosen.value.id }), {
        onFinish: () => {
            chosen.value = null
        },
    })
}
</script>

<template>
    <PageHeader eyebrow="Mercado" title="Mercado de" gold="personagens" subtitle="Personagens à venda pelos próprios jogadores, com atributos e resets." />

    <section class="card overflow-hidden">
        <FilterForm :action="route('plugins.market.character')">
            <div class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_220px_auto]">
                <input name="search" :value="filters?.search || ''" placeholder="Buscar personagem..." class="input" />
                <select name="order" :value="filters?.order || ''" class="input">
                    <option value="">Mais recentes</option>
                    <option value="price_asc">Menor preço</option>
                    <option value="price_desc">Maior preço</option>
                </select>
                <button type="submit">Buscar</button>
            </div>
        </FilterForm>

        <div v-if="list.length" class="grid gap-4 p-4 lg:grid-cols-2">
            <article v-for="ad in list" :key="ad.id" class="flex flex-col rounded-2xl border border-zinc-800 bg-black/25 p-5">
                <div class="flex items-center gap-4">
                    <img :src="portrait(ad.character?.Avatar)" alt="" class="h-20 w-20 shrink-0 rounded-2xl border border-zinc-800 object-cover" />
                    <div class="min-w-0 flex-1">
                        <Link :href="route('profile.show', { type: 'char', name: ad.character?.Name })" class="block truncate font-display text-xl font-extrabold text-white hover:text-blue-300">{{ ad.character?.Name }}</Link>
                        <span class="chip mt-1">{{ classes?.[classOf(ad)]?.name }}</span>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-xs text-zinc-500">Preço</p>
                        <p class="font-display text-xl font-extrabold text-blue-400">{{ money(ad.price) }}</p>
                        <p class="text-[11px] text-zinc-500">{{ coinName }}</p>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-5">
                    <div v-for="[label, value] in stats(ad)" :key="label" class="rounded-xl border border-zinc-800 bg-black/30 px-3 py-2">
                        <p class="text-[11px] text-zinc-500">{{ label }}</p>
                        <p class="font-display text-sm font-extrabold text-white">{{ money(value) }}</p>
                    </div>
                </div>

                <div v-if="open[ad.id] && extra(ad).length" class="mt-2 grid grid-cols-2 gap-2 sm:grid-cols-4">
                    <div v-for="[label, value] in extra(ad)" :key="label" class="rounded-xl border border-blue-500/25 bg-blue-950/40 px-3 py-2">
                        <p class="text-[11px] text-zinc-400">{{ label }}</p>
                        <p class="font-display text-sm font-extrabold text-blue-300">{{ money(value) }}</p>
                    </div>
                </div>

                <div class="mt-auto flex gap-2 pt-4">
                    <button v-if="extra(ad).length" type="button" class="btn-soft btn-sm" @click="open[ad.id] = !open[ad.id]">{{ open[ad.id] ? 'Menos detalhes' : 'Mais detalhes' }}</button>
                    <button type="button" class="btn-primary btn-sm flex-1" @click="ask(ad)">Comprar</button>
                </div>
            </article>
        </div>
        <div v-else class="p-4"><p class="empty">Nenhum personagem à venda no momento.</p></div>

        <div class="px-4 pb-5"><Pager :source="characters" /></div>
    </section>

    <Modal :open="Boolean(chosen)" title="Confirmar compra" width="max-w-sm" @close="chosen = null">
        <div v-if="chosen" class="space-y-5 p-6 text-center">
            <img :src="portrait(chosen.character?.Avatar)" alt="" class="mx-auto h-20 w-20 rounded-2xl border border-zinc-800 object-cover" />
            <p class="text-sm text-zinc-300">
                Comprar <strong class="text-white">{{ chosen.character?.Name }}</strong> por
                <strong class="text-white">{{ money(chosen.price) }} {{ coinName }}</strong>?
            </p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" class="btn-soft" @click="chosen = null">Cancelar</button>
                <button type="button" class="btn-primary" :disabled="form.processing" @click="buy">{{ form.processing ? 'Comprando...' : 'Confirmar' }}</button>
            </div>
        </div>
    </Modal>
</template>
