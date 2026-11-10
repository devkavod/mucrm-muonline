<script setup>
import { computed, ref, watch } from 'vue'
import { Link } from '@inertiajs/vue3'
import SectionTitle from '../SectionTitle.vue'
import Mark from '../Mark.vue'
import { money, rows } from '../../lib/list'

const props = defineProps({
    rankings: { type: [Array, Object], default: () => [] },
    eventRankings: { type: [Array, Object], default: () => [] },
    showRankings: { type: Boolean, default: false },
    showEvents: { type: Boolean, default: false },
    staff: { type: Array, default: () => [] },
})

/**
 * O backend manda grupos [{title, rankings}] (estilos table/compact)
 * ou um único bloco {rankings} com o primeiro de cada categoria (estilo box).
 */
function boardsOf(payload) {
    if (Array.isArray(payload)) {
        return payload
            .filter((group) => group && group.rankings)
            .map((group) => ({ title: group.title || 'Ranking', list: rows(group.rankings), box: false }))
    }

    if (payload && typeof payload === 'object' && payload.rankings) {
        return [{ title: 'Destaques', list: rows(payload.rankings), box: true }]
    }

    return []
}

const groups = computed(() => [
    { id: 'rankings', label: 'Rankings', boards: props.showRankings ? boardsOf(props.rankings) : [] },
    { id: 'events', label: 'Rankings de eventos', boards: props.showEvents ? boardsOf(props.eventRankings) : [] },
].filter((group) => group.boards.length))

const active = ref(groups.value[0]?.id || '')
const group = computed(() => groups.value.find((item) => item.id === active.value) || groups.value[0] || null)

watch(() => groups.value.map((item) => item.id).join(), () => {
    active.value = groups.value[0]?.id || ''
})

const columns = computed(() => ((group.value?.boards.length || 0) >= 2 ? 'md:grid-cols-2' : ''))

function offline(member) {
    return String(member.status).toLowerCase() === 'offline'
}

function guildRow(rank) {
    return rank.type !== 'char'
}

function title(rank) {
    return guildRow(rank) ? rank.guild : rank.name
}

function profile(type, name) {
    return route('profile.show', { type, name })
}

function score(value) {
    return value !== null && value !== '' && !Number.isNaN(Number(value)) ? money(value) : value
}

const medal = ['text-blue-300', 'text-zinc-200', 'text-[#d08a4e]']
</script>

<template>
    <section v-if="group || staff.length" id="rankings" class="scroll-mt-32 px-4 py-14 sm:px-6">
        <div class="mx-auto max-w-[1400px]">
            <SectionTitle title="Hall da" gold="fama" subtitle="Os jogadores e guilds que dominam o servidor neste momento.">
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <div v-if="groups.length > 1" class="tabs">
                        <button
                            v-for="item in groups"
                            :key="item.id"
                            type="button"
                            :class="item.id === group.id ? 'tab-on' : 'tab'"
                            @click="active = item.id"
                        >
                            {{ item.label }}
                        </button>
                    </div>
                    <Link :href="route('rankings')" class="btn-ghost btn-sm">Ranking completo</Link>
                </div>
            </SectionTitle>

            <div :class="['grid items-start gap-5', group && staff.length ? 'lg:grid-cols-[1fr_320px]' : '']">
            <div v-if="group" :class="['grid gap-5', columns]">
                <article v-for="(board, boardIndex) in group.boards" :key="`${group.id}-${boardIndex}`" class="card overflow-hidden">
                    <div class="card-head py-3.5">
                        <h3 class="card-title">{{ board.title }}</h3>
                        <span class="chip">Top {{ board.list.length }}</span>
                    </div>

                    <ol v-if="board.list.length" class="divide-y divide-zinc-800/70">
                        <li v-for="(rank, index) in board.list" :key="`${title(rank)}-${index}`" class="flex items-center gap-3 px-5 py-2.5 hover:bg-zinc-900/50">
                            <span :class="['w-5 shrink-0 text-center font-display text-sm font-extrabold', medal[index] || 'text-zinc-600']">{{ index + 1 }}</span>

                            <Mark v-if="guildRow(rank)" :svg="rank.mark" class-name="h-9 w-9 shrink-0" />
                            <img v-else :src="rank.avatar" alt="" class="h-9 w-9 shrink-0 rounded-lg border border-zinc-800 object-cover" />

                            <div class="min-w-0 flex-1">
                                <Link :href="profile(guildRow(rank) ? 'guild' : 'char', title(rank))" class="block truncate text-sm font-semibold text-white hover:text-blue-300">
                                    {{ title(rank) }}
                                </Link>
                                <div class="flex min-w-0 items-center gap-x-2.5 text-[11px] text-zinc-500">
                                    <span v-if="board.box" class="truncate font-semibold text-blue-400/90">{{ rank.title }}</span>
                                    <template v-if="guildRow(rank)">
                                        <span v-if="rank.master" class="truncate">GM {{ rank.master }}</span>
                                    </template>
                                    <template v-else>
                                        <span v-if="rank.level" class="shrink-0">Lv. {{ rank.level }}</span>
                                        <span v-if="rank.guild" class="flex min-w-0 items-center gap-1">
                                            <Mark :svg="rank.mark" class-name="h-3 w-3 shrink-0" />
                                            <span class="truncate">{{ rank.guild }}</span>
                                        </span>
                                    </template>
                                </div>
                            </div>

                            <span class="shrink-0 text-right">
                                <span class="font-display text-sm font-extrabold tabular-nums text-white">{{ score(rank.score) }}</span>
                                <span v-if="rank.tag" class="ml-1 font-display text-[10px] font-bold uppercase text-blue-400">{{ rank.tag }}</span>
                            </span>
                        </li>
                    </ol>

                    <p v-else class="px-5 py-10 text-center text-sm text-zinc-500">Sem pontuação registrada ainda.</p>
                </article>
            </div>

            <aside v-if="staff.length" class="card overflow-hidden">
                <div class="card-head py-3.5">
                    <h3 class="card-title">Equipe do jogo</h3>
                    <span class="chip-ok">{{ staff.filter((member) => !offline(member)).length }} online</span>
                </div>
                <ul class="divide-y divide-zinc-800/70">
                    <li v-for="member in staff" :key="member.name" class="flex items-center justify-between gap-3 px-5 py-3">
                        <Link :href="route('profile.show', { type: 'char', name: member.name })" class="truncate text-sm font-semibold text-zinc-100 hover:text-blue-300">{{ member.name }}</Link>
                        <span :class="offline(member) ? 'chip' : 'chip-ok'">
                            <span :class="['h-1.5 w-1.5 rounded-full', offline(member) ? 'bg-zinc-600' : 'bg-emerald-400']" />
                            <span class="capitalize">{{ member.status }}</span>
                        </span>
                    </li>
                </ul>
            </aside>
            </div>
        </div>
    </section>
</template>
