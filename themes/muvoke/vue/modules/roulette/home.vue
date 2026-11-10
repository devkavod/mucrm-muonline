<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import PageHeader from '@theme/components/PageHeader.vue'
import { openLogin } from '@theme/lib/login'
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
    blue: 'bg-gradient-to-t from-sky-600/50 to-transparent',
    purple: 'bg-gradient-to-t from-purple-600/50 to-transparent',
    pink: 'bg-gradient-to-t from-pink-500/50 to-transparent',
    red: 'bg-gradient-to-t from-red-600/50 to-transparent',
    gold: 'bg-gradient-to-t from-amber-400/50 to-transparent',
}

const bars = {
    blue: 'bg-sky-500',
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
    blue: 'text-sky-400',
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
    <PageHeader eyebrow="Sorte" title="Roleta da" gold="sorte" subtitle="Gire e ganhe um dos prêmios da lista abaixo.">
        <div class="flex flex-wrap gap-3">
            <div class="rounded-2xl border border-white/10 bg-black/55 px-6 py-4 text-center backdrop-blur-sm">
                <p class="text-[11px] uppercase text-zinc-400">Custo por giro</p>
                <p class="mt-1 font-display text-lg font-extrabold text-white">{{ cost }} <span class="text-xs text-zinc-400">{{ coin_name }}</span></p>
            </div>
            <div v-if="logged" class="rounded-2xl border border-blue-500/30 bg-black/55 px-6 py-4 text-center backdrop-blur-sm">
                <p class="text-[11px] uppercase text-zinc-400">Seu saldo</p>
                <p class="mt-1 font-display text-lg font-extrabold text-blue-400">{{ coins }} <span class="text-xs text-zinc-400">{{ coin_name }}</span></p>
            </div>
        </div>
    </PageHeader>

    <section class="card overflow-hidden p-5 sm:p-8">
        <div
            ref="viewport"
            class="relative mx-auto max-w-3xl overflow-hidden rounded-2xl border border-zinc-800 bg-black/50 py-6"
            :style="{ maskImage: maskStyle, WebkitMaskImage: maskStyle }"
        >
            <div class="pointer-events-none absolute bottom-0 left-1/2 top-0 z-20 w-0.5 -translate-x-1/2 bg-blue-300 shadow-[0_0_14px_rgba(255,166,43,0.9)]">
                <span class="absolute -top-1 left-1/2 h-0 w-0 -translate-x-1/2 border-x-[7px] border-t-[9px] border-x-transparent border-t-blue-300" />
                <span class="absolute -bottom-1 left-1/2 h-0 w-0 -translate-x-1/2 border-x-[7px] border-b-[9px] border-x-transparent border-b-blue-300" />
            </div>
            <div class="flex will-change-transform" :style="reelStyle" @transitionend="onSpinEnd">
                <article
                    v-for="(prize, index) in reel"
                    :key="`${prize?.id}-${index}`"
                    :class="['relative mx-1.5 flex h-[140px] w-[110px] shrink-0 flex-col items-center justify-end overflow-hidden rounded-xl border border-black/40', backgrounds[prize?.rarity || 'blue'] || backgrounds.blue]"
                >
                    <div :class="['absolute inset-0 opacity-40', glows[prize?.rarity || 'blue'] || glows.blue]" />
                    <img :src="prize?.image || fallback" :alt="prize?.name || ''" class="relative z-10 mb-3 h-16 w-16 object-contain drop-shadow-lg" />
                    <div :class="['relative z-10 h-1.5 w-full', bars[prize?.rarity || 'blue'] || bars.blue]" />
                </article>
            </div>
        </div>

        <div class="mt-6 flex flex-col items-center gap-3">
            <button v-if="logged" type="button" class="btn-primary btn-lg min-w-56" :disabled="busy || spinning || !list.length" @click="spin">
                {{ spinning ? 'Abrindo...' : busy ? 'Sorteando...' : 'Girar roleta' }}
            </button>
            <button v-else type="button" class="btn-primary btn-lg min-w-56" @click="openLogin">Entrar para girar</button>
            <p :class="['text-center text-sm font-semibold', error ? 'text-blood-300' : 'text-zinc-400']">{{ message }}</p>
        </div>
    </section>

    <section class="card overflow-hidden">
        <div class="card-head">
            <h2 class="card-title">Possíveis prêmios</h2>
            <span class="chip">{{ list.length }}</span>
        </div>
        <div v-if="list.length" class="grid grid-cols-2 gap-3 p-5 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6">
            <article v-for="prize in list" :key="prize.id" class="flex flex-col items-center rounded-2xl border border-zinc-800 bg-black/25 p-4 text-center transition-colors hover:border-zinc-600">
                <img :src="prize.image || fallback" :alt="prize.name" :class="['h-14 w-14 object-contain', prize.image ? '' : 'opacity-40']" />
                <span class="mt-2 text-sm font-semibold text-zinc-100">{{ prize.name }}</span>
                <span :class="['mt-0.5 text-[11px] font-bold uppercase', labels[prize.rarity] || labels.blue]">{{ prize.rarity }}</span>
            </article>
        </div>
        <div v-else class="p-5"><p class="empty">Nenhum prêmio configurado ainda.</p></div>
    </section>
</template>

