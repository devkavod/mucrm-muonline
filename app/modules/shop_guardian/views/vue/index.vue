<script setup>
import { computed, reactive } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import Section from '@theme/components/Section.vue'
import Pager from '@theme/components/Pager.vue'
import { rows } from '@theme/lib/list'
import { guardianSchema } from '@theme/lib/schemas'

const props = defineProps(['items', 'coins'])

const page = usePage()
const list = computed(() => rows(props.items))
const logged = computed(() => Boolean(page.props.auth?.user))
const quantities = reactive({})
const form = useForm({ qty: 1 })

function qtyOf(item) {
    return quantities[item.id] ?? 1
}

function notesOf(item) {
    return String(item.description || '').split(',').map((note) => note.trim()).filter(Boolean)
}

function soldOf(item) {
    return Number(item.sold || 0)
}

function stockOf(item) {
    return Number(item.quantity || 0)
}

function progress(item) {
    const stock = stockOf(item)

    return stock > 0 ? Math.min(100, (soldOf(item) / stock) * 100) : 0
}

function decrease(item) {
    quantities[item.id] = Math.max(1, qtyOf(item) - 1)
}

function increase(item) {
    quantities[item.id] = qtyOf(item) + 1
}

function submit(item) {
    const qty = qtyOf(item)
    const parsed = guardianSchema.safeParse({ qty })

    if (!parsed.success) return

    form.transform(() => ({ qty }))
    form.post(route('guardian.packages.buy', { item: item.id }))
}
</script>

<template>
    <Section title="Novidades exclusivas para você!">
        <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 xl:grid-cols-3">
            <template v-if="list.length">
                <article v-for="item in list" :key="item.id" class="relative flex flex-col overflow-hidden rounded border border-zinc-800 bg-zinc-900/40">
                    <div class="group absolute right-3 top-3 z-20">
                        <span class="text-xs text-zinc-500">i</span>
                        <div class="absolute right-0 top-full z-50 mt-2 hidden min-w-52 rounded border border-zinc-800 bg-zinc-950 p-3 group-hover:block">
                            <p v-for="note in notesOf(item)" :key="note" class="text-[11px] text-zinc-300">• {{ note }}</p>
                        </div>
                    </div>
                    <div class="flex aspect-square items-center justify-center bg-zinc-950/50 p-8">
                        <img :src="src(`platform/guardian/packages/${item.imagem}`)" :alt="item.name" class="max-h-full max-w-full object-contain" />
                    </div>
                    <div class="flex flex-1 flex-col border-t border-zinc-800/50 p-5 text-center">
                        <h3 class="truncate text-sm font-semibold uppercase text-zinc-100">{{ item.name }}</h3>
                        <div v-if="item.limited" class="mt-3 rounded border border-zinc-800 bg-zinc-950/40 p-2.5">
                            <p class="text-[10px] font-bold uppercase text-amber-500">Limitado</p>
                            <p class="text-[10px] uppercase text-zinc-400">{{ soldOf(item) }} / {{ stockOf(item) }} vendidos</p>
                            <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-zinc-800">
                                <div class="h-full bg-amber-500" :style="{ width: `${progress(item)}%` }" />
                            </div>
                        </div>
                        <p class="mt-3 text-[10px] uppercase tracking-wider text-zinc-500">Preço Total</p>
                        <p class="text-lg font-medium text-emerald-400">{{ Number(item.price || 0) * qtyOf(item) }} <span class="text-xs uppercase text-zinc-500">{{ coins?.[item.coin_discount]?.name }}</span></p>
                        <div class="mx-auto my-4 flex items-center gap-2 rounded border border-zinc-800 bg-zinc-950/60 p-1.5">
                            <button type="button" class="px-2" @click="decrease(item)">-</button>
                            <span class="w-8 text-center text-sm font-bold text-zinc-100">{{ qtyOf(item) }}</span>
                            <button type="button" class="px-2" @click="increase(item)">+</button>
                        </div>
                        <form v-if="logged" @submit.prevent="submit(item)">
                            <button type="submit" :disabled="form.processing" class="w-full rounded bg-zinc-200 py-2.5 text-xs font-bold uppercase tracking-widest text-zinc-900">Comprar</button>
                        </form>
                        <p v-else class="rounded bg-zinc-800 py-2.5 text-xs font-bold uppercase text-zinc-600">Faça login para comprar</p>
                    </div>
                </article>
            </template>
            <p v-else class="col-span-full py-16 text-center text-sm italic text-zinc-500">Nenhum item encontrado nesta subcategoria.</p>
        </div>
        <div class="px-4 pb-4"><Pager :source="items" /></div>
    </Section>
</template>
