<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import { Link } from '@inertiajs/vue3'
import { ChevronRight, Crown, LayoutGrid, List, Shield, Trophy, UserRound } from 'lucide-vue-next'
import Mark from '../components/Mark.vue'
import { money } from '../lib/list'

const props = defineProps(['boards', 'style', 'active'])

const list = computed(() => (Array.isArray(props.boards) ? props.boards : []))

/** Ranking pedido na URL; sem slug, abre o primeiro. */
function indexOf(slug) {
    const found = list.value.findIndex((board) => board.slug === slug)

    return found >= 0 ? found : list.value.length ? 0 : -1
}

const selected = ref(indexOf(props.active))

watch(() => props.active, (slug) => {
    selected.value = indexOf(slug)
})

function onPop() {
    const match = window.location.pathname.match(/\/ranking\/([^/]+)\/?$/)

    selected.value = indexOf(match ? decodeURIComponent(match[1]) : '')
}

onMounted(() => window.addEventListener('popstate', onPop))
onUnmounted(() => window.removeEventListener('popstate', onPop))

function choose(index) {
    const target = list.value[index]

    selected.value = index

    if (target?.slug) {
        window.history.pushState({}, '', route('rankings.show', { slug: target.slug }))
    }
}

const board = computed(() => (selected.value >= 0 ? list.value[selected.value] : null))
const ranks = computed(() => (Array.isArray(board.value?.rankings) ? board.value.rankings : []))
const guilds = computed(() => ranks.value.some((rank) => rank.type !== 'char'))

/* Visualização: padrão vem da config (rankings.geral_stats.style); a escolha do visitante fica salva. */
const STORE = 'muvoke.rankings.view'

function storedView() {
    try {
        const value = window.localStorage.getItem(STORE)

        return value === 'table' || value === 'cards' ? value : null
    } catch {
        return null
    }
}

const view = ref(storedView() || (props.style === 'table' ? 'table' : 'cards'))

function setView(value) {
    view.value = value

    try {
        window.localStorage.setItem(STORE, value)
    } catch {
        // sem armazenamento: só vale nesta visita
    }
}

/* Pódio: 2º, 1º, 3º em telas largas. */
const podium = computed(() => {
    const top = ranks.value.slice(0, 3)

    return top.length === 3 ? [top[1], top[0], top[2]] : top
})
const rest = computed(() => ranks.value.slice(3))

const medals = {
    1: { text: 'text-blue-300', ring: 'border-blue-400/60', glow: 'shadow-[0_0_50px_-12px_rgba(245,158,11,0.6)]', bg: 'from-blue-950/80' },
    2: { text: 'text-zinc-200', ring: 'border-zinc-400/50', glow: '', bg: 'from-zinc-800/60' },
    3: { text: 'text-[#e0a06b]', ring: 'border-[#b8703c]/60', glow: '', bg: 'from-[#3a2112]/70' },
}

function position(rank, index) {
    return Number(rank.count) || index + 1
}

function title(rank) {
    return rank.type === 'char' ? rank.name : rank.guild
}

function profile(rank) {
    return route('profile.show', { type: rank.type === 'char' ? 'char' : 'guild', name: title(rank) })
}

function score(value) {
    return value !== null && value !== '' && !Number.isNaN(Number(value)) ? money(value) : value
}

function key(rank, index) {
    return `${rank.type}-${title(rank)}-${index}`
}

function kindOf(item) {
    return item?.rankings?.[0]?.type === 'guild' ? 'guild' : 'char'
}
</script>

<template>
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel px-8 py-10 sm:px-12">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_85%_30%,rgba(245,158,11,0.16),transparent_45%)]" />
        <Trophy :size="150" :stroke-width="0.8" class="absolute -bottom-6 right-8 hidden text-blue-500/15 sm:block" />
        <div class="relative">
            <p class="eyebrow">Hall da fama</p>
            <h1 class="display mt-3 text-4xl sm:text-5xl">Rankings do <span class="text-gold">servidor</span></h1>
            <p class="mt-3 max-w-xl text-sm text-zinc-300">Os melhores jogadores e guilds de cada categoria, atualizados direto do jogo.</p>
        </div>
    </section>

    <div v-if="list.length" class="grid items-start gap-5 lg:grid-cols-[280px_1fr]">
        <aside class="card overflow-hidden lg:sticky lg:top-24">
            <p class="border-b border-zinc-800 px-5 py-4 font-display text-sm font-extrabold uppercase text-white">Categorias</p>
            <nav class="flex gap-2 overflow-x-auto p-2 lg:flex-col lg:gap-1 lg:overflow-visible">
                <button
                    v-for="(item, index) in list"
                    :key="`${item.slug}-${index}`"
                    type="button"
                    :class="[
                        'group flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-left transition-colors lg:w-full',
                        selected === index ? 'bg-blue-950/60 text-blue-300 shadow-[inset_2px_0_0_var(--color-blue-400)]' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white',
                    ]"
                    @click="choose(index)"
                >
                    <span :class="['flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border', selected === index ? 'border-blue-500/40 bg-blue-950 text-blue-400' : 'border-zinc-800 bg-black/30 text-zinc-500']">
                        <Shield v-if="kindOf(item) === 'guild'" :size="15" />
                        <UserRound v-else :size="15" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold">{{ item.title }}</span>
                        <span class="block text-[11px] text-zinc-500">Top {{ item.rankings?.length || 0 }}<template v-if="item.tag"> · {{ item.tag }}</template></span>
                    </span>
                    <ChevronRight :size="15" class="hidden shrink-0 text-zinc-600 lg:block" />
                </button>
            </nav>
        </aside>

        <div v-if="board" class="card min-w-0 overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4">
                <h2 class="flex items-center gap-2.5 font-display text-lg font-extrabold uppercase text-white">
                    <Trophy :size="20" class="text-blue-400" />
                    {{ board.title }}
                </h2>
                <div class="flex rounded-full border border-zinc-800 bg-black/40 p-1">
                    <button
                        type="button"
                        :class="['flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-display text-[11px] font-bold uppercase transition-colors', view === 'cards' ? 'bg-blue-500 text-[#2b1700]' : 'text-zinc-400 hover:text-white']"
                        @click="setView('cards')"
                    >
                        <LayoutGrid :size="14" /> Cards
                    </button>
                    <button
                        type="button"
                        :class="['flex items-center gap-1.5 rounded-full px-3.5 py-1.5 font-display text-[11px] font-bold uppercase transition-colors', view === 'table' ? 'bg-blue-500 text-[#2b1700]' : 'text-zinc-400 hover:text-white']"
                        @click="setView('table')"
                    >
                        <List :size="14" /> Tabela
                    </button>
                </div>
            </div>

            <div v-if="!ranks.length" class="flex flex-col items-center px-6 py-16 text-center">
                <Trophy :size="40" :stroke-width="1.2" class="text-zinc-700" />
                <p class="mt-4 font-display text-lg font-extrabold uppercase text-white">Ranking vazio</p>
                <p class="mt-1 text-sm text-zinc-500">Ninguém pontuou nesta categoria ainda.</p>
            </div>

            <!-- Cards: pódio com os 3 primeiros + demais em grade -->
            <div v-else-if="view === 'cards'" class="space-y-5 p-5">
                <div class="grid items-end gap-4 sm:grid-cols-3">
                    <article
                        v-for="rank in podium"
                        :key="key(rank, rank.count)"
                        :class="[
                            'relative flex flex-col items-center overflow-hidden rounded-2xl border bg-gradient-to-b to-transparent px-4 text-center',
                            medals[rank.count]?.ring || 'border-zinc-800',
                            medals[rank.count]?.glow,
                            medals[rank.count]?.bg || 'from-zinc-900',
                            Number(rank.count) === 1 ? 'order-first pb-6 pt-8 sm:order-none' : 'pb-5 pt-6',
                        ]"
                    >
                        <Crown v-if="Number(rank.count) === 1" :size="26" class="absolute left-1/2 top-2 -translate-x-1/2 text-blue-400" />
                        <span :class="['font-display text-xs font-black uppercase', medals[rank.count]?.text]">#{{ rank.count }}</span>

                        <div :class="['relative mt-3 rounded-2xl border-2 bg-black/40 p-1', medals[rank.count]?.ring, Number(rank.count) === 1 ? 'h-24 w-24' : 'h-20 w-20']">
                            <Mark v-if="rank.type !== 'char'" :svg="rank.mark" class-name="h-full w-full overflow-hidden rounded-xl" />
                            <img v-else :src="rank.avatar" alt="" class="h-full w-full rounded-xl object-cover" />
                        </div>

                        <Link :href="profile(rank)" :class="['mt-4 block max-w-full truncate font-display font-extrabold text-white hover:text-blue-300', Number(rank.count) === 1 ? 'text-xl' : 'text-lg']">
                            {{ title(rank) }}
                        </Link>

                        <div class="mt-1.5 flex min-h-5 flex-wrap items-center justify-center gap-x-2.5 gap-y-1 text-xs text-zinc-400">
                            <span v-if="rank.type === 'char' && rank.level">Level {{ rank.level }}</span>
                            <Link v-if="rank.type === 'char' && rank.guild" :href="route('profile.show', { type: 'guild', name: rank.guild })" class="flex items-center gap-1 hover:text-zinc-100">
                                <Mark :svg="rank.mark" class-name="h-3.5 w-3.5" />
                                {{ rank.guild }}
                            </Link>
                            <Link v-if="rank.type !== 'char' && rank.master" :href="route('profile.show', { type: 'char', name: rank.master })" class="flex items-center gap-1.5 hover:text-zinc-100">
                                <img :src="rank.avatar" alt="" class="h-4 w-4 rounded object-cover" />
                                GM {{ rank.master }}
                            </Link>
                        </div>

                        <p class="mt-4 inline-flex items-baseline gap-1.5 rounded-full border border-zinc-700 bg-black/50 px-4 py-1.5">
                            <span :class="['font-display text-lg font-black tabular-nums', medals[rank.count]?.text || 'text-white']">{{ score(rank.score) }}</span>
                            <span class="font-display text-[10px] font-bold uppercase text-zinc-400">{{ board.tag }}</span>
                        </p>
                    </article>
                </div>

                <div v-if="rest.length" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <article v-for="(rank, index) in rest" :key="key(rank, index)" class="flex items-center gap-3 rounded-xl border border-zinc-800 bg-black/25 p-3 transition-colors hover:border-zinc-700">
                        <span class="w-8 shrink-0 text-center font-display text-sm font-black text-zinc-500">#{{ position(rank, index + 3) }}</span>
                        <Mark v-if="rank.type !== 'char'" :svg="rank.mark" class-name="h-11 w-11 shrink-0" />
                        <img v-else :src="rank.avatar" alt="" class="h-11 w-11 shrink-0 rounded-lg border border-zinc-800 object-cover" />
                        <div class="min-w-0 flex-1">
                            <Link :href="profile(rank)" class="block truncate text-sm font-semibold text-white hover:text-blue-300">{{ title(rank) }}</Link>
                            <p class="truncate text-[11px] text-zinc-500">
                                <template v-if="rank.type === 'char'">
                                    <template v-if="rank.level">Lv. {{ rank.level }}</template>
                                    <template v-if="rank.level && rank.guild"> · </template>
                                    {{ rank.guild }}
                                </template>
                                <template v-else-if="rank.master">GM {{ rank.master }}</template>
                            </p>
                        </div>
                        <span class="shrink-0 text-right">
                            <span class="block font-display text-sm font-extrabold tabular-nums text-white">{{ score(rank.score) }}</span>
                            <span class="block font-display text-[10px] font-bold uppercase text-blue-400">{{ board.tag }}</span>
                        </span>
                    </article>
                </div>
            </div>

            <!-- Tabela -->
            <div v-else class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-zinc-800 font-display text-[11px] font-bold uppercase tracking-[0.08em] text-zinc-500">
                            <th class="w-20 px-5 py-3.5 text-center">Pos.</th>
                            <th class="px-3 py-3.5">{{ guilds ? 'Guild' : 'Personagem' }}</th>
                            <th class="px-3 py-3.5">{{ guilds ? 'Guild Master' : 'Guild' }}</th>
                            <th v-if="!guilds" class="w-24 px-3 py-3.5 text-center">Level</th>
                            <th class="w-36 px-5 py-3.5 text-right">{{ board.tag || 'Pontos' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/70">
                        <tr v-for="(rank, index) in ranks" :key="key(rank, index)" :class="['transition-colors hover:bg-zinc-900/50', position(rank, index) === 1 ? 'bg-blue-950/30' : '']">
                            <td class="px-5 py-3 text-center">
                                <span
                                    v-if="position(rank, index) <= 3"
                                    :class="['inline-flex h-8 w-8 items-center justify-center rounded-full border-2 bg-black/40 font-display text-sm font-black', medals[position(rank, index)].ring, medals[position(rank, index)].text]"
                                >
                                    {{ position(rank, index) }}
                                </span>
                                <span v-else class="font-display text-sm font-bold text-zinc-500">{{ position(rank, index) }}</span>
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    <Mark v-if="rank.type !== 'char'" :svg="rank.mark" class-name="h-10 w-10 shrink-0" />
                                    <img v-else :src="rank.avatar" alt="" class="h-10 w-10 shrink-0 rounded-lg border border-zinc-800 object-cover" />
                                    <Link :href="profile(rank)" class="truncate font-semibold text-white hover:text-blue-300">{{ title(rank) }}</Link>
                                </div>
                            </td>
                            <td class="px-3 py-3 text-zinc-400">
                                <Link v-if="rank.type === 'char' && rank.guild" :href="route('profile.show', { type: 'guild', name: rank.guild })" class="flex items-center gap-2 hover:text-zinc-100">
                                    <Mark :svg="rank.mark" class-name="h-5 w-5" />
                                    {{ rank.guild }}
                                </Link>
                                <Link v-else-if="rank.type !== 'char' && rank.master" :href="route('profile.show', { type: 'char', name: rank.master })" class="flex items-center gap-2 hover:text-zinc-100">
                                    <img :src="rank.avatar" alt="" class="h-6 w-6 rounded object-cover" />
                                    {{ rank.master }}
                                </Link>
                                <span v-else class="text-zinc-700">—</span>
                            </td>
                            <td v-if="!guilds" class="px-3 py-3 text-center text-zinc-300">{{ rank.level || '—' }}</td>
                            <td class="px-5 py-3 text-right font-display font-extrabold tabular-nums text-white">{{ score(rank.score) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div v-else class="card flex flex-col items-center px-6 py-16 text-center">
        <Trophy :size="40" :stroke-width="1.2" class="text-zinc-700" />
        <p class="mt-4 font-display text-lg font-extrabold uppercase text-white">Nenhum ranking configurado</p>
        <p class="mt-1 text-sm text-zinc-500">Os rankings aparecem aqui assim que forem ativados no painel.</p>
    </div>
</template>
