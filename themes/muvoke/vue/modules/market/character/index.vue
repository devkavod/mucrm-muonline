<script setup>
import { computed, reactive } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import Section from '@theme/components/Section.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import { money, portrait, rows } from '@theme/lib/list'

const props = defineProps(['characters', 'coin', 'classes', 'columns', 'filters'])

const page = usePage()
const list = computed(() => rows(props.characters))
const form = useForm({})
const open = reactive({})

function logged() {
    return Boolean(page.props.auth?.user)
}

function classOf(ad) {
    const character = ad.character || {}

    return character.Class ?? character.class
}

function isLord(ad) {
    const id = Number(classOf(ad))

    return id === 64 || id === 65
}

function buy(ad) {
    form.post(route('plugins.market.character.buy', { id: ad.id }))
}
</script>

<template>
    <Section title="Mercado de Personagens">
        <FilterForm :action="route('plugins.market.character')">
            <div class="flex flex-col gap-2 p-4 sm:flex-row">
                <input name="search" :value="filters?.search || ''" placeholder="Buscar personagem..." class="flex-1 rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2 text-sm" />
                <select name="order" :value="filters?.order || ''" class="rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2 text-sm">
                    <option value="">Ordenar</option>
                    <option value="price_asc">Preço: Crescente</option>
                    <option value="price_desc">Preço: Decrescente</option>
                </select>
                <button type="submit">Buscar</button>
            </div>
        </FilterForm>
        <div class="grid grid-cols-1 gap-6 p-4">
            <template v-if="list.length">
                <article v-for="ad in list" :key="ad.id" class="grid grid-cols-1 gap-6 border-b border-zinc-900 pb-6 lg:grid-cols-12">
                    <div class="lg:col-span-4">
                        <div class="flex flex-col items-center rounded border border-zinc-800 bg-zinc-900 p-6">
                            <img :src="portrait(ad.character?.Avatar)" alt="" class="h-40 w-40 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.8)]" />
                            <h2 class="mt-4 text-xl font-bold tracking-tight text-zinc-100">
                                <Link :href="route('profile.show', { type: 'char', name: ad.character?.Name })" class="hover:text-white">{{ ad.character?.Name }}</Link>
                            </h2>
                            <span class="mt-2 inline-block rounded-full border border-zinc-800 bg-zinc-950 px-3 py-1 text-xs font-black uppercase tracking-widest text-zinc-500">{{ classes?.[classOf(ad)]?.name }}</span>
                            <button
                                type="button"
                                class="mt-4 w-full rounded border border-zinc-800 bg-zinc-950/50 py-2 text-[10px] font-black uppercase tracking-wider text-zinc-500 hover:text-zinc-300"
                                @click="open[ad.id] = !open[ad.id]"
                            >{{ open[ad.id] ? 'Ocultar Estatísticas' : 'Ampliar Estatísticas' }}</button>
                        </div>
                    </div>
                    <div class="space-y-6 lg:col-span-8">
                        <div>
                            <h3 class="mb-3 text-xs font-semibold uppercase tracking-wider text-zinc-400">Atributos Base</h3>
                            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                                <div class="rounded border border-zinc-800 bg-zinc-900 p-3 text-center"><p class="text-[10px] font-black uppercase text-zinc-500">Força</p><p class="text-lg font-bold text-zinc-100">{{ ad.character?.Strength ?? 0 }}</p></div>
                                <div class="rounded border border-zinc-800 bg-zinc-900 p-3 text-center"><p class="text-[10px] font-black uppercase text-zinc-500">Agilidade</p><p class="text-lg font-bold text-zinc-100">{{ ad.character?.Dexterity ?? 0 }}</p></div>
                                <div class="rounded border border-zinc-800 bg-zinc-900 p-3 text-center"><p class="text-[10px] font-black uppercase text-zinc-500">Vitalidade</p><p class="text-lg font-bold text-zinc-100">{{ ad.character?.Vitality ?? 0 }}</p></div>
                                <div class="rounded border border-zinc-800 bg-zinc-900 p-3 text-center"><p class="text-[10px] font-black uppercase text-zinc-500">Energia</p><p class="text-lg font-bold text-zinc-100">{{ ad.character?.Energy ?? 0 }}</p></div>
                                <div v-if="isLord(ad)" class="rounded border border-zinc-800 bg-zinc-900 p-3 text-center"><p class="text-[10px] font-black uppercase text-zinc-500">Comando</p><p class="text-lg font-bold text-zinc-100">{{ ad.character?.Leadership ?? 0 }}</p></div>
                            </div>
                        </div>
                        <div v-if="open[ad.id]" class="divide-y divide-zinc-800 overflow-hidden rounded border border-zinc-900 bg-zinc-900/30">
                            <div class="flex items-center justify-between p-3"><span class="text-sm font-medium">Resets Totais</span><span class="rounded bg-zinc-800 px-3 py-1 text-xs font-bold text-zinc-100">{{ (columns?.resets ? ad.character?.[columns.resets] : 0) ?? 0 }}</span></div>
                            <div class="flex items-center justify-between p-3"><span class="text-sm font-medium">Master Resets</span><span class="rounded bg-zinc-800 px-3 py-1 text-xs font-bold text-amber-500">{{ (columns?.mresets ? ad.character?.[columns.mresets] : 0) ?? 0 }}</span></div>
                            <div class="flex items-center justify-between p-3"><span class="text-sm font-medium">Pontos PK</span><span class="rounded bg-zinc-800 px-3 py-1 text-xs font-bold text-rose-500">{{ (columns?.pk ? `${ad.character?.[columns.pk]} kills` : 0) ?? 0 }}</span></div>
                            <div class="flex items-center justify-between p-3"><span class="text-sm font-medium">Status de Herói</span><span class="rounded bg-zinc-800 px-3 py-1 text-xs font-bold text-sky-500">{{ (columns?.hero ? ad.character?.[columns.hero] : 0) ?? 0 }}</span></div>
                        </div>
                        <div class="rounded border border-zinc-800 bg-zinc-900 p-5">
                            <p class="mb-2 text-xs font-black uppercase text-zinc-500">Preço do Personagem</p>
                            <div class="flex flex-col items-end gap-4 sm:flex-row">
                                <p class="w-full rounded border border-zinc-800 bg-zinc-950 px-4 py-2.5 text-sm text-zinc-100">{{ money(ad.price) }} {{ coin?.name || coin }}</p>
                                <button
                                    v-if="logged()"
                                    type="button"
                                    :disabled="form.processing"
                                    class="w-full rounded bg-zinc-100 px-6 py-3 text-xs font-bold uppercase tracking-widest text-zinc-950 hover:bg-zinc-200 sm:w-auto"
                                    @click="buy(ad)"
                                >Comprar</button>
                                <p v-else class="w-full rounded bg-zinc-800 px-4 py-2.5 text-center text-xs font-bold uppercase tracking-widest text-zinc-600 sm:w-32">Você precisa estar logado</p>
                            </div>
                        </div>
                    </div>
                </article>
            </template>
            <p v-else class="rounded border border-zinc-800 bg-zinc-900 py-12 text-center text-sm text-zinc-500">Nenhum personagem encontrado no mercado no momento.</p>
        </div>
        <div class="px-4 pb-4"><Pager :source="characters" /></div>
    </Section>
</template>
