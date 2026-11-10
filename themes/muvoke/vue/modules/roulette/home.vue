<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import Section from '@theme/components/Section.vue'
import { rows } from '@theme/lib/list'

const cardWidth = 122

const backgrounds = {
    blue: 'bg-[#1a2332]',
    purple: 'bg-[#241a32]',
    pink: 'bg-[#321a28]',
    red: 'bg-[#321a1a]',
    gold: 'bg-[#322a14]',
}

const glows = {
    blue: 'bg-gradient-to-t from-blue-600/50 to-transparent',
    purple: 'bg-gradient-to-t from-purple-600/50 to-transparent',
    pink: 'bg-gradient-to-t from-pink-500/50 to-transparent',
    red: 'bg-gradient-to-t from-red-600/50 to-transparent',
    gold: 'bg-gradient-to-t from-amber-400/50 to-transparent',
}

const bars = {
    blue: 'bg-blue-500',
    purple: 'bg-purple-500',
    pink: 'bg-pink-500',
    red: 'bg-red-500',
    gold: 'bg-amber-400',
}

const labels = {
    gold: 'text-amber-400',
    red: 'text-red-400',
    pink: 'text-pink-400',
    purple: 'text-purple-400',
    blue: 'text-blue-400',
}

function waitFrames(count) {
    return new Promise((resolve) => {
        const step = () => {
            count -= 1

            if (count <= 0) {
                resolve()
                return
            }

            requestAnimationFrame(step)
        }

        requestAnimationFrame(step)
    })
}

const props = defineProps(['prizes', 'cost', 'coin_name', 'balance'])

const page = usePage()
const list = computed(() => rows(props.prizes))
const viewport = ref(null)
let pending = null
let spinningFlag = false
let frame = null

const reel = ref([])
const offset = ref(0)
const spinning = ref(false)
const busy = ref(false)
const message = ref('Clique para abrir a caixa!')
const error = ref(false)
const coins = ref(Number(props.balance || 0))
const logged = computed(() => Boolean(page.props.auth?.user))
const fallback = src('images/icon.png')

const maskStyle = 'linear-gradient(to right, transparent, black 12%, black 88%, transparent)'

const reelStyle = computed(() => ({
    transform: `translateX(${offset.value}px)`,
    transition: spinning.value ? 'transform 6s cubic-bezier(0.12, 0.75, 0.08, 1)' : 'none',
}))

function pick() {
    return list.value[Math.floor(Math.random() * list.value.length)]
}

function center(items) {
    const width = viewport.value?.clientWidth || 700
    const mid = Math.floor(items.length / 2)

    offset.value = (width / 2) - (mid * cardWidth) - (cardWidth / 2)
}

function idle() {
    if (!list.value.length) {
        return
    }

    const items = Array.from({ length: 40 }, pick)

    reel.value = items

    if (frame !== null) {
        cancelAnimationFrame(frame)
    }

    frame = requestAnimationFrame(() => center(items))
}

function finish() {
    if (!spinningFlag || !pending) {
        return
    }

    message.value = `Parabéns! Você ganhou: ${pending.nome}`
    error.value = false
    spinningFlag = false
    spinning.value = false
    busy.value = false
    pending = null
}

function onSpinEnd(event) {
    if (event.target !== event.currentTarget || event.propertyName !== 'transform') {
        return
    }

    finish()
}

async function animate(data) {
    const winner = list.value.find((prize) => prize.id === data.prize_id) || {
        id: data.prize_id,
        name: data.nome,
        image: data.imagem,
        rarity: data.rarity,
    }
    const total = 60
    const winIndex = 45 + Math.floor(Math.random() * 5)
    const items = Array.from({ length: total }, (_, index) => (index === winIndex ? winner : (pick() || winner)))

    spinningFlag = false
    spinning.value = false
    reel.value = items
    offset.value = 0
    await nextTick()
    await waitFrames(2)

    const width = viewport.value?.clientWidth || 700
    const jitter = (Math.random() * 40) - 20

    spinningFlag = true
    spinning.value = true
    await nextTick()
    await waitFrames(2)
    offset.value = (width / 2) - (winIndex * cardWidth) - (cardWidth / 2) + jitter
}

async function spin() {
    if (busy.value || spinning.value || !logged.value || !list.value.length) {
        return
    }

    const token = page.props.csrf_token

    busy.value = true
    error.value = false
    message.value = 'Sorteando prêmio...'
    pending = null

    try {
        const response = await fetch(route('plugins.roulette.spin'), {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: `_token=${encodeURIComponent(token || '')}`,
        })
        const data = await response.json()

        if (!data.sucesso) {
            message.value = data.mensagem || 'Não foi possível girar.'
            error.value = true
            busy.value = false
            return
        }

        if (typeof data.balance === 'number') {
            coins.value = data.balance
        }

        pending = data
        message.value = 'Abrindo...'
        await animate(data)
    } catch {
        message.value = 'Falha na comunicação com o servidor.'
        error.value = true
        spinningFlag = false
        spinning.value = false
        busy.value = false
        pending = null
    }
}

watch(() => list.value.length, idle)
onMounted(idle)
onBeforeUnmount(() => {
    if (frame !== null) {
        cancelAnimationFrame(frame)
    }
})
</script>

<template>
    <Section title="Roleta da Sorte">
        <div class="space-y-6 p-4">
            <div class="flex flex-wrap items-center justify-between gap-3 rounded border border-zinc-800 bg-zinc-900/50 p-4">
                <p class="text-xs font-semibold text-zinc-400">Custo por giro: <span class="font-bold text-zinc-100">{{ cost }} {{ coin_name }}</span></p>
                <p v-if="logged" class="text-xs font-semibold text-zinc-400">Saldo: <span class="font-bold text-emerald-400">{{ coins }} {{ coin_name }}</span></p>
                <p v-else class="text-xs font-semibold text-zinc-500">Faça login no painel para girar</p>
            </div>

            <div
                ref="viewport"
                class="relative mx-auto max-w-lg overflow-hidden rounded border border-zinc-800 bg-[#0e0f12] py-6"
                :style="{ maskImage: maskStyle, WebkitMaskImage: maskStyle }"
            >
                <div class="pointer-events-none absolute top-0 bottom-0 left-1/2 z-20 w-0.5 -translate-x-1/2 bg-[#f0d55c] shadow-[0_0_12px_rgba(240,213,92,0.8)]">
                    <span class="absolute -top-1 left-1/2 h-0 w-0 -translate-x-1/2 border-x-[6px] border-t-[8px] border-x-transparent border-t-[#f0d55c]" />
                    <span class="absolute -bottom-1 left-1/2 h-0 w-0 -translate-x-1/2 border-x-[6px] border-b-[8px] border-x-transparent border-b-[#f0d55c]" />
                </div>
                <div class="flex will-change-transform" :style="reelStyle" @transitionend="onSpinEnd">
                    <article
                        v-for="(prize, index) in reel"
                        :key="`${prize?.id}-${index}`"
                        :class="['relative mx-1.5 flex h-[140px] w-[110px] shrink-0 flex-col items-center justify-end overflow-hidden rounded-sm border border-black/40', backgrounds[prize?.rarity || 'blue'] || backgrounds.blue]"
                    >
                        <div :class="['absolute inset-0 opacity-40', glows[prize?.rarity || 'blue'] || glows.blue]" />
                        <img :src="prize?.image || fallback" :alt="prize?.name || ''" class="relative z-10 mb-3 h-16 w-16 object-contain drop-shadow-lg" />
                        <div :class="['relative z-10 h-1.5 w-full', bars[prize?.rarity || 'blue'] || bars.blue]" />
                    </article>
                </div>
            </div>

            <div class="flex flex-col items-center gap-3">
                <button
                    type="button"
                    :disabled="busy || spinning || !logged || !list.length"
                    class="rounded bg-zinc-100 px-8 py-3 text-sm font-bold uppercase tracking-wider text-zinc-950 hover:bg-white disabled:cursor-not-allowed disabled:opacity-50"
                    @click="spin"
                >{{ spinning ? 'Abrindo...' : busy ? 'Sorteando...' : 'Abrir Caixa' }}</button>
                <p :class="['text-center text-xs font-semibold uppercase tracking-wider', error ? 'text-rose-400' : 'text-zinc-500']">{{ message }}</p>
            </div>

            <div v-if="list.length">
                <h3 class="mb-4 flex items-center gap-2 font-semibold text-zinc-100">
                    <span class="h-4 w-1 rounded-full bg-zinc-500" />
                    Possíveis prêmios
                </h3>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">
                    <article v-for="prize in list" :key="prize.id" class="flex flex-col items-center rounded border border-zinc-800 bg-zinc-900/40 p-3 hover:border-zinc-600">
                        <img :src="prize.image || fallback" :alt="prize.name" :class="['mb-2 h-12 w-12 object-contain', prize.image ? '' : 'opacity-40']" />
                        <span class="text-center text-[10px] font-bold uppercase tracking-widest text-zinc-400">{{ prize.name }}</span>
                        <span :class="['mt-1 text-[9px] font-bold uppercase', labels[prize.rarity] || labels.blue]">{{ prize.rarity }}</span>
                    </article>
                </div>
            </div>
            <p v-else class="rounded border border-dashed border-zinc-800 py-12 text-center text-sm text-zinc-600">Nenhum prêmio configurado ainda.</p>
        </div>
    </Section>
</template>
