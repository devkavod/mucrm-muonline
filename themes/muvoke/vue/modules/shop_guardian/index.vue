<script setup>
import { computed, reactive } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import PageHeader from '@theme/components/PageHeader.vue'
import Pager from '@theme/components/Pager.vue'
import { money, rows } from '@theme/lib/list'
import { guardianSchema } from '@theme/lib/schemas'
import { openLogin } from '@theme/lib/login'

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
    if (!logged.value) {
        openLogin()

        return
    }

    const qty = qtyOf(item)
    const parsed = guardianSchema.safeParse({ qty })

    if (!parsed.success) return

    form.transform(() => ({ qty }))
    form.post(route('guardian.packages.buy', { item: item.id }))
}
</script>

<template>
    <PageHeader eyebrow="Ofertas" title="Pacotes" gold="promocionais" subtitle="Ofertas exclusivas, algumas com estoque limitado." />

    <section v-if="list.length" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <article v-for="item in list" :key="item.id" class="card flex flex-col overflow-hidden transition-colors hover:border-blue-500/40">
            <div class="relative flex aspect-[4/3] items-center justify-center bg-[radial-gradient(circle,rgba(255,138,28,0.14),transparent_65%)] p-8">
                <img :src="src(`platform/guardian/packages/${item.imagem}`)" :alt="item.name" class="max-h-full max-w-full object-contain drop-shadow-[0_8px_20px_rgba(0,0,0,0.7)]" />
                <span v-if="item.limited" class="chip-bad absolute left-4 top-4">Limitado</span>
            </div>

            <div class="flex flex-1 flex-col border-t border-zinc-800 p-5">
                <h2 class="font-display text-lg font-extrabold uppercase text-white">{{ item.name }}</h2>

                <ul v-if="notesOf(item).length" class="mt-3 space-y-1 text-sm text-zinc-400">
                    <li v-for="note in notesOf(item)" :key="note" class="flex gap-2"><span class="text-blue-400">•</span>{{ note }}</li>
                </ul>

                <div v-if="item.limited" class="mt-4">
                    <div class="flex justify-between text-xs text-zinc-500">
                        <span>Vendidos</span>
                        <span class="font-semibold text-zinc-300">{{ soldOf(item) }} / {{ stockOf(item) }}</span>
                    </div>
                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-zinc-800">
                        <div class="h-full rounded-full bg-gradient-to-r from-blood-500 to-blue-400" :style="{ width: `${progress(item)}%` }" />
                    </div>
                </div>

                <div class="mt-auto flex items-end justify-between gap-3 pt-5">
                    <div>
                        <p class="text-xs text-zinc-500">Total</p>
                        <p class="font-display text-2xl font-extrabold text-blue-400">{{ money(Number(item.price || 0) * qtyOf(item)) }} <span class="text-xs font-bold text-zinc-500">{{ coins?.[item.coin_discount]?.name }}</span></p>
                    </div>
                    <div class="flex items-center rounded-full border border-zinc-800 bg-black/40 p-1">
                        <button type="button" aria-label="Diminuir" class="flex h-8 w-8 items-center justify-center rounded-full font-bold text-zinc-300 hover:bg-zinc-800" @click="decrease(item)">−</button>
                        <span class="w-8 text-center font-display text-sm font-extrabold text-white">{{ qtyOf(item) }}</span>
                        <button type="button" aria-label="Aumentar" class="flex h-8 w-8 items-center justify-center rounded-full font-bold text-zinc-300 hover:bg-zinc-800" @click="increase(item)">+</button>
                    </div>
                </div>

                <button type="button" class="btn-primary mt-4 w-full" :disabled="form.processing" @click="submit(item)">
                    {{ logged ? 'Comprar' : 'Entrar para comprar' }}
                </button>
            </div>
        </article>
    </section>
    <p v-else class="empty">Nenhum pacote promocional disponível no momento.</p>

    <Pager :source="items" />
</template>
