<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import SectionTitle from '../SectionTitle.vue'
import Mark from '../Mark.vue'

/**
 * Campeões de config/events_custom.php:
 * team  → members [{ name, level, avatar }] (Dupla / Trio)
 * guild → guild { name, master, mark } (Battle Guild)
 */
const props = defineProps({
    events: { type: Array, default: () => [] },
})

const boards = computed(() => props.events.map((event) => {
    const members = Array.isArray(event.members) ? event.members : []
    const size = Math.max(Number(event.size || 0), members.length)

    return {
        ...event,
        members,
        team: event.type === 'team' ? Array.from({ length: size }, (_, index) => members[index] || null) : [],
        filled: event.type === 'team' ? members.length > 0 : Boolean(event.guild),
    }
}))

function charLink(name) {
    return to('profile.show', { type: 'char', name })
}

function guildLink(name) {
    return to('profile.show', { type: 'guild', name })
}

const frame = 'block rounded-2xl bg-gradient-to-b from-[#ffc24a] via-[#ff8a1c] to-[#e2481a] p-[2px] shadow-[0_0_24px_rgba(255,138,28,0.3)] transition-transform hover:-translate-y-1'
const empty = 'flex h-[100px] w-[100px] items-center justify-center rounded-2xl border-2 border-dashed border-zinc-700 bg-black/30 font-display text-3xl font-extrabold text-zinc-700'
</script>

<template>
    <section v-if="boards.length" id="eventos-pvp" class="relative overflow-hidden border-y border-zinc-900 px-4 py-14 sm:px-6">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(239,59,36,0.14),transparent_60%)]" aria-hidden="true" />

        <div class="relative mx-auto max-w-[1400px]">
            <SectionTitle title="Campeões dos" gold="eventos" subtitle="Os vencedores das arenas PvP e das batalhas entre guilds." />

            <div :class="['grid gap-5', boards.length >= 3 ? 'lg:grid-cols-3' : boards.length === 2 ? 'mx-auto max-w-5xl md:grid-cols-2' : 'mx-auto max-w-xl']">
                <article v-for="board in boards" :key="board.key" class="card relative flex flex-col overflow-hidden px-5 pb-7 pt-5 text-center transition-colors hover:border-blue-500/40">
                    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(255,138,28,0.22),transparent_70%)]" aria-hidden="true" />

                    <div class="relative text-left">
                        <h3 class="font-display text-lg font-extrabold uppercase tracking-wide text-white">{{ board.title }}</h3>
                        <p v-if="board.mode" class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500">{{ board.mode }}</p>
                    </div>

                    <div class="relative mx-auto mt-6 w-fit">

                        <!-- Dupla / Trio: um quadro por personagem -->
                        <div v-if="board.type === 'team'" class="flex flex-wrap items-start justify-center gap-2.5">
                            <template v-for="(member, index) in board.team" :key="index">
                                <Link v-if="member" :href="charLink(member.name)" class="group w-[100px]" :title="member.name">
                                    <span :class="frame">
                                        <span class="block h-24 w-24 overflow-hidden rounded-[14px] bg-panel">
                                            <img v-if="member.avatar" :src="member.avatar" :alt="member.name" class="h-full w-full object-cover" />
                                        </span>
                                    </span>
                                    <span class="mt-2 block truncate text-sm font-bold text-white group-hover:text-blue-300">{{ member.name }}</span>
                                    <span v-if="member.level" class="block text-[11px] text-zinc-500">Lv. {{ member.level }}</span>
                                </Link>
                                <div v-else class="w-[100px]">
                                    <div :class="empty">?</div>
                                    <span class="mt-2 block text-sm font-bold text-zinc-600">—</span>
                                </div>
                            </template>
                        </div>

                        <!-- Battle Guild: brasão da guild -->
                        <template v-else>
                            <Link v-if="board.guild" :href="guildLink(board.guild.name)" class="group block" :title="board.guild.name">
                                <span :class="frame">
                                    <span class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-[14px] bg-panel">
                                        <Mark :svg="board.guild.mark" class-name="h-24 w-24" />
                                    </span>
                                </span>
                            </Link>
                            <div v-else :class="empty">?</div>
                        </template>
                    </div>

                    <template v-if="board.type === 'guild' && board.guild">
                        <p class="eyebrow relative mt-5">Guild campeã</p>
                        <Link :href="guildLink(board.guild.name)" class="relative mt-1 block truncate font-display text-xl font-extrabold text-white hover:text-blue-300">{{ board.guild.name }}</Link>
                        <p v-if="board.guild.master" class="relative mt-0.5 truncate text-xs text-zinc-500">GM {{ board.guild.master }}</p>
                    </template>

                    <p v-else-if="board.filled" class="eyebrow relative mt-5">{{ board.size === 3 ? 'Trio campeão' : 'Dupla campeã' }}</p>

                    <template v-else>
                        <p class="eyebrow relative mt-5 !text-zinc-500">Aguardando campeão</p>
                        <p class="relative mt-1 text-sm text-zinc-500">O próximo vencedor aparece aqui.</p>
                    </template>
                </article>
            </div>
        </div>
    </section>
</template>
