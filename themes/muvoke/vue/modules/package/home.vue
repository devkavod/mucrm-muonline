<script setup>
import { computed, ref } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import PageHeader from '@theme/components/PageHeader.vue'
import Pager from '@theme/components/Pager.vue'
import FilterForm from '@theme/components/FilterForm.vue'
import Modal from '@theme/components/Modal.vue'
import { money, rows } from '@theme/lib/list'
import { openLogin } from '@theme/lib/login'

const types = { gold: 'Moedas', vip: 'Plano VIP', combo: 'Combo' }

const props = defineProps(['packages', 'coins', 'filters'])

const page = usePage()
const list = computed(() => rows(props.packages))
const logged = computed(() => Boolean(page.props.auth?.user))
const form = useForm({})
const chosen = ref(null)

function chipOf(item) {
    return item.type === 'vip' || item.type === 'combo' ? 'chip-gold' : 'chip'
}

function priceCoin(item) {
    return props.coins?.[item.coin_discount]?.name || 'R$'
}

function ask(item) {
    if (!logged.value) {
        openLogin()

        return
    }

    chosen.value = item
}

function buy() {
    if (!chosen.value) {
        return
    }

    form.post(route('plugins.packages.buy', { package: chosen.value.id }), {
        onFinish: () => {
            chosen.value = null
        },
    })
}
</script>

<template>
    <PageHeader eyebrow="Loja" title="Pacotes e" gold="VIP" subtitle="Moedas, planos VIP e combos para turbinar sua conta." />

    <section class="card overflow-hidden">
        <FilterForm :action="route('plugins.packages')">
            <div class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_220px_auto]">
                <input name="search" :value="filters?.search || ''" placeholder="Buscar pacote..." class="input" />
                <select name="type" :value="filters?.type || ''" class="input">
                    <option value="">Todos os pacotes</option>
                    <option value="gold">Moedas</option>
                    <option value="vip">Planos VIP</option>
                    <option value="combo">Combos</option>
                </select>
                <button type="submit">Filtrar</button>
            </div>
        </FilterForm>

        <div v-if="list.length" class="grid gap-4 p-4 md:grid-cols-2 xl:grid-cols-3">
            <article v-for="item in list" :key="item.id" class="flex flex-col rounded-2xl border border-zinc-800 bg-black/25 p-5 transition-colors hover:border-blue-500/40">
                <div class="flex items-start gap-4">
                    <img :src="src(`platform/packages/${item.image}`)" :alt="item.title" class="h-20 w-20 shrink-0 object-contain" />
                    <div class="min-w-0">
                        <span :class="chipOf(item)">{{ types[item.type] || item.type }}</span>
                        <h2 class="mt-2 font-display text-lg font-extrabold leading-tight text-white">{{ item.title }}</h2>
                    </div>
                </div>

                <p v-if="item.description" class="mt-3 line-clamp-3 text-sm text-zinc-400">{{ item.description }}</p>

                <ul class="mt-4 space-y-1.5 rounded-xl border border-zinc-800 bg-black/30 p-3 text-sm">
                    <li v-if="item.type === 'gold' || item.type === 'combo'" class="flex justify-between gap-3">
                        <span class="text-zinc-500">Moedas</span>
                        <span class="font-semibold text-white">+ {{ money(item.quantity_coin) }} {{ coins?.[item.type_coin]?.name || '' }}</span>
                    </li>
                    <li v-if="item.type === 'vip' || item.type === 'combo'" class="flex justify-between gap-3">
                        <span class="text-zinc-500">VIP</span>
                        <span class="font-semibold text-white">+ {{ item.quantity_vip }} dias</span>
                    </li>
                </ul>

                <div class="mt-auto flex items-center justify-between gap-3 pt-5">
                    <p class="font-display text-2xl font-extrabold text-blue-400">{{ item.price }} <span class="text-xs font-bold text-zinc-500">{{ priceCoin(item) }}</span></p>
                    <button type="button" class="btn-primary btn-sm" @click="ask(item)">Comprar</button>
                </div>
            </article>
        </div>
        <div v-else class="p-4"><p class="empty">Nenhum pacote disponível no momento.</p></div>

        <div class="px-4 pb-5"><Pager :source="packages" /></div>
    </section>

    <Modal :open="Boolean(chosen)" title="Confirmar compra" width="max-w-sm" @close="chosen = null">
        <div v-if="chosen" class="space-y-5 p-6 text-center">
            <img :src="src(`platform/packages/${chosen.image}`)" alt="" class="mx-auto h-20 w-20 object-contain" />
            <p class="text-sm text-zinc-300">
                Comprar <strong class="text-white">{{ chosen.title }}</strong> por
                <strong class="text-white">{{ chosen.price }} {{ priceCoin(chosen) }}</strong>?
            </p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" class="btn-soft" @click="chosen = null">Cancelar</button>
                <button type="button" class="btn-primary" :disabled="form.processing" @click="buy">{{ form.processing ? 'Comprando...' : 'Confirmar' }}</button>
            </div>
        </div>
    </Modal>
</template>
