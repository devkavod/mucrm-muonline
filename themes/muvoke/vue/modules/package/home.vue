<script setup>
import { computed, reactive } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import Section from '@theme/components/Section.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import { money, rows } from '@theme/lib/list'

const types = { gold: 'Moedas', vip: 'Plano VIP', combo: 'Combo' }

const props = defineProps(['packages', 'coins', 'filters'])

const page = usePage()
const list = computed(() => rows(props.packages))
const logged = computed(() => Boolean(page.props.auth?.user))
const open = reactive({})
const form = useForm({})

function toneOf(item) {
    return item.type === 'vip' ? 'text-purple-400' : item.type === 'combo' ? 'text-indigo-400' : 'text-amber-400'
}

function buy(item) {
    form.post(route('plugins.packages.buy', { package: item.id }))
}
</script>

<template>
    <Section title="Loja de Pacotes e VIPs">
        <FilterForm :action="route('plugins.packages')">
            <div class="flex flex-wrap items-center gap-4 px-4 pt-4">
                <input name="search" :value="filters?.search || ''" placeholder="Buscar por nome do pacote..." class="min-w-0 flex-1 rounded border border-zinc-800 bg-zinc-900/30 px-4 py-2 text-sm text-zinc-100" />
                <select name="type" :value="filters?.type || ''" class="rounded border border-zinc-800 bg-zinc-900/30 px-3 py-2 text-sm text-zinc-300">
                    <option value="">Todos os Pacotes</option>
                    <option value="gold">Apenas Moedas</option>
                    <option value="vip">Apenas Planos VIP</option>
                    <option value="combo">Combos Especiais</option>
                </select>
                <button type="submit">Filtrar</button>
            </div>
        </FilterForm>
        <div class="grid grid-cols-1 gap-6 p-4 md:grid-cols-2">
            <template v-if="list.length">
                <article v-for="item in list" :key="item.id" class="flex flex-col justify-between rounded-2xl border border-zinc-900 bg-zinc-900/40 p-5">
                    <div class="flex items-center gap-4">
                        <img :src="src(`platform/packages/${item.image}`)" :alt="item.title" class="h-24 w-24 object-contain" />
                        <div class="min-w-0">
                            <div class="relative flex items-center gap-1.5">
                                <h2 class="truncate text-base font-semibold text-zinc-100">{{ item.title }}</h2>
                                <button type="button" class="text-xs text-zinc-500" @mouseenter="open[item.id] = true" @mouseleave="open[item.id] = false">i</button>
                                <p v-if="open[item.id]" class="absolute bottom-full left-0 z-10 mb-2 w-64 rounded border border-zinc-800 bg-zinc-950 p-3 text-xs text-zinc-400">{{ item.description || 'Nenhuma especificação detalhada fornecida para este pacote.' }}</p>
                            </div>
                            <span :class="['mt-1 inline-block rounded-full border px-2.5 py-0.5 text-[9px] font-semibold uppercase tracking-widest', toneOf(item)]">{{ types[item.type] || item.type }}</span>
                        </div>
                    </div>
                    <div class="mt-4 space-y-2 rounded border border-zinc-900/60 bg-zinc-950/40 p-3 text-xs text-zinc-300">
                        <p v-if="item.type === 'gold' || item.type === 'combo'" class="flex justify-between"><span>Moedas</span><span>+ {{ money(item.quantity_coin) }} {{ coins?.[item.type_coin]?.name || 'Unidades' }}</span></p>
                        <p v-if="item.type === 'vip' || item.type === 'combo'" class="flex justify-between"><span>Privilégio</span><span>+ {{ item.quantity_vip }} Dias VIP</span></p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-zinc-900/60 pt-3">
                        <p class="font-bold text-emerald-400">{{ item.price }} <span class="text-[10px] text-zinc-500">{{ coins?.[item.coin_discount]?.name || 'R$' }}</span></p>
                        <button v-if="logged" type="button" :disabled="form.processing" class="rounded bg-zinc-100 px-4 py-2.5 text-[10px] font-bold uppercase tracking-widest text-zinc-950" @click="buy(item)">Adquirir</button>
                        <span v-else class="rounded bg-zinc-800 px-4 py-2.5 text-[10px] font-bold uppercase text-zinc-600">Bloqueado</span>
                    </div>
                </article>
            </template>
            <p v-else class="col-span-full py-16 text-center text-sm text-zinc-500">Nenhum pacote promocional disponível no momento.</p>
        </div>
        <div class="px-4 pb-4"><Pager :source="packages" /></div>
    </Section>
</template>
