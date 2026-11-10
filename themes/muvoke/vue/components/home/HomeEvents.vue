<script setup>
import { computed, ref } from 'vue'
import { CalendarDays, Castle, Clock, Crown, Flame, Ghost, Shield, Skull, Sparkles, Swords } from 'lucide-vue-next'
import Modal from '../Modal.vue'
import { useEventClock } from '../../layouts/events'

const props = defineProps({
    events: { type: Object, default: () => ({}) },
})

const { dailyList, weeklyList } = useEventClock(
    () => props.events?.daily,
    () => props.events?.weekly,
)

/** Próximas ocorrências, das mais perto para as mais longe. */
const upcoming = computed(() => [...dailyList.value, ...weeklyList.value].sort((a, b) => a.diff - b.diff))
const cards = computed(() => upcoming.value.slice(0, 5))

const calendar = ref(false)

/** Ícone pelo nome do evento; sem correspondência usa espadas. */
const rules = [
    [/blood\s*castle/i, Castle],
    [/chaos\s*castle/i, Swords],
    [/devil|square|kundun|medusa|boss|selupan|nightmare/i, Skull],
    [/illusion|temple|white\s*wizard|wizard/i, Sparkles],
    [/invas|golden|monster|ghost|lunar/i, Ghost],
    [/rei|king|lorde|lord/i, Crown],
    [/siege|castelo|guerra|war/i, Shield],
    [/fogo|fire|chama|dragon|drag/i, Flame],
]

function iconOf(name) {
    const hit = rules.find(([pattern]) => pattern.test(String(name)))

    return hit ? hit[1] : Swords
}

function soon(event) {
    return event.diff <= 300
}
</script>

<template>
    <section v-if="upcoming.length" id="eventos" class="scroll-mt-32 px-4 py-8 sm:px-6">
        <div class="mx-auto max-w-[1400px]">
            <div class="mb-4 flex items-center justify-between gap-4">
                <h2 class="flex items-center gap-2.5 font-display text-base font-extrabold uppercase text-zinc-100">
                    <CalendarDays :size="20" class="text-blue-400" />
                    Próximos eventos
                </h2>
                <button type="button" class="btn-ghost btn-sm" @click="calendar = true">Calendário de eventos</button>
            </div>

            <div class="flex snap-x gap-3 overflow-x-auto pb-1 md:grid md:grid-cols-3 md:overflow-visible lg:grid-cols-5">
                <article
                    v-for="(event, index) in cards"
                    :key="`${event.kind}-${event.name}`"
                    :class="[
                        'relative flex min-h-[150px] w-[240px] shrink-0 snap-start flex-col overflow-hidden rounded-xl border p-4 md:w-auto',
                        index === 0
                            ? 'border-blue-500/40 bg-[radial-gradient(circle_at_85%_20%,rgba(245,158,11,0.22),transparent_60%),linear-gradient(180deg,#1d160d,#120e0a)]'
                            : 'border-zinc-800 bg-[radial-gradient(circle_at_85%_20%,rgba(255,255,255,0.05),transparent_60%),linear-gradient(180deg,#16120d,#100d09)]',
                    ]"
                >
                    <component
                        :is="iconOf(event.name)"
                        :size="64"
                        :stroke-width="1.3"
                        :class="['absolute -right-1 top-2 drop-shadow-[0_6px_14px_rgba(0,0,0,0.8)]', index === 0 ? 'text-blue-400' : 'text-zinc-600']"
                    />

                    <span :class="['relative self-start rounded-md px-2 py-1 font-mono text-sm font-bold', index === 0 ? 'bg-blue-400 text-[#2b1700]' : 'bg-white/10 text-zinc-100']">
                        {{ event.at }}
                    </span>
                    <span v-if="event.kind === 'weekly'" class="relative mt-1.5 text-[11px] capitalize text-zinc-400">{{ event.dayName }}</span>

                    <div class="relative mt-auto pt-6">
                        <h3 :class="['line-clamp-2 font-display text-lg font-extrabold uppercase leading-tight', index === 0 ? 'text-white' : 'text-zinc-200']">
                            {{ event.name }}
                        </h3>
                        <p v-if="soon(event)" class="mt-1 flex items-center gap-1.5 font-display text-[11px] font-extrabold uppercase text-emerald-400">
                            <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-emerald-400" />
                            Começando · {{ event.countdown }}
                        </p>
                        <p v-else class="mt-1 font-mono text-xs tabular-nums text-zinc-400">{{ event.countdown }}</p>
                    </div>
                </article>
            </div>
        </div>

        <Modal :open="calendar" title="Calendário de eventos" width="max-w-3xl" @close="calendar = false">
            <div class="divide-y divide-zinc-800">
                <div v-for="event in upcoming" :key="`cal-${event.kind}-${event.name}`" class="flex flex-col gap-3 px-6 py-4 sm:flex-row sm:items-start">
                    <div class="flex min-w-0 items-center gap-3 sm:w-64 sm:shrink-0">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-zinc-800 bg-black/40 text-blue-400">
                            <component :is="iconOf(event.name)" :size="20" />
                        </span>
                        <div class="min-w-0">
                            <p class="truncate font-display text-sm font-extrabold uppercase text-white">{{ event.name }}</p>
                            <p class="flex items-center gap-1 text-xs text-zinc-500">
                                <Clock :size="12" />
                                {{ event.kind === 'weekly' ? `${event.dayName} · em ${event.countdown}` : `em ${event.countdown}` }}
                            </p>
                        </div>
                    </div>
                    <div class="flex-1 space-y-2">
                        <p v-if="event.kind === 'weekly'" class="text-xs capitalize text-zinc-400">{{ event.days.join(', ') }}</p>
                        <div class="flex flex-wrap gap-1.5">
                            <span
                                v-for="time in event.times"
                                :key="time"
                                :class="['rounded-md px-2 py-0.5 font-mono text-xs', time === event.at ? 'bg-blue-400 font-bold text-[#2b1700]' : 'bg-zinc-900 text-zinc-300']"
                            >
                                {{ time }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <p class="border-t border-zinc-800 px-6 py-3 text-xs text-zinc-500">Horário de Brasília (UTC−3). Em destaque, a próxima ocorrência.</p>
        </Modal>
    </section>
</template>
