<script setup>
import { computed, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { theme_src } from '@mucrm/asset'
import { CalendarDays, Check, Copy, CopyCheck, Crown, Gem, RotateCcw, Sparkles, Tag, Terminal, TrendingUp, Users, X, Zap } from 'lucide-vue-next'
import SectionTitle from '../components/SectionTitle.vue'
import { money } from '../lib/list'
import { useEventClock } from '../layouts/events'

const props = defineProps(['server'])

/*
 * Conteúdo fixo do tema (o backend não envia estes dados).
 * Edite aqui os planos VIP e os comandos do seu servidor.
 */
const plans = ['Free', 'Silver', 'Gold']

const vips = [
    { resource: 'Alterar Nickname', values: [false, true, true] },
    { resource: 'Resets Acumulativos', values: [true, true, true] },
    { resource: 'Master Reset', values: [false, false, true] },
]

const commands = [
    { command: '/online', description: 'Verifica se o servidor está online' },
]

const page = usePage()
const shell = computed(() => page.props.shell || {})
const server = computed(() => props.server || shell.value.server || {})
const name = computed(() => server.value.name || page.props.app?.name || 'MUCRM')
const banner = theme_src('images/banner.jpg')

const online = computed(() => (shell.value.online || []).reduce((sum, row) => sum + (Number(row.total) || 0), 0))
const isOnline = computed(() => server.value.status === undefined || Number(server.value.status) === 1)

const stats = computed(() => [
    { icon: Tag, label: 'Versão', value: server.value.version },
    { icon: Gem, label: 'Drop', value: server.value.bug_bless },
    { icon: TrendingUp, label: 'Level máximo', value: server.value.max_level },
    { icon: Zap, label: 'Pontos máximos', value: server.value.max_points ? money(server.value.max_points) : '' },
    { icon: RotateCcw, label: 'Tipo de reset', value: String(server.value.type_reset || '').trim() },
    { icon: Users, label: 'Jogadores online', value: money(online.value) },
].filter((stat) => stat.value))

const { dailyList, weeklyList } = useEventClock(
    () => shell.value.events?.daily,
    () => shell.value.events?.weekly,
)

const tab = ref('daily')
const agenda = computed(() => (tab.value === 'daily' ? dailyList.value : weeklyList.value))

const copied = ref('')

async function copy(text) {
    try {
        await navigator.clipboard.writeText(text)
        copied.value = text
        window.setTimeout(() => {
            if (copied.value === text) {
                copied.value = ''
            }
        }, 1500)
    } catch {
        copied.value = ''
    }
}
</script>

<template>
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
        <div class="absolute inset-0 bg-cover bg-center opacity-35" :style="{ backgroundImage: `url('${banner}')` }" />
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,9,7,0.97)_0%,rgba(11,9,7,0.82)_55%,rgba(11,9,7,0.5)_100%)]" />

        <div class="relative grid gap-8 p-8 sm:p-12 lg:grid-cols-[1fr_auto] lg:items-center">
            <div>
                <p class="eyebrow flex items-center gap-2">
                    Informações gerais
                    <span :class="['flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[10px]', isOnline ? 'bg-emerald-500/15 text-emerald-400' : 'bg-blood-500/15 text-blood-300']">
                        <span :class="['h-1.5 w-1.5 rounded-full', isOnline ? 'bg-emerald-400' : 'bg-blood-400']" />
                        {{ isOnline ? 'Online' : 'Offline' }}
                    </span>
                </p>
                <h1 class="display mt-3 text-4xl sm:text-5xl">Conheça o <span class="text-gold">{{ name }}</span></h1>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-zinc-300">
                    Configurações do servidor, agenda de eventos, vantagens VIP e comandos do jogo, tudo em um só lugar.
                </p>
            </div>

            <div v-if="server.experience" class="rounded-2xl border border-blue-500/30 bg-black/55 px-10 py-7 text-center shadow-[0_0_50px_-15px_rgba(245,158,11,0.5)] backdrop-blur-sm">
                <Sparkles :size="24" class="mx-auto text-blue-400" />
                <p class="mt-2 font-display text-[11px] font-extrabold uppercase tracking-[0.12em] text-zinc-400">Experiência</p>
                <p class="display text-gold mt-1 text-5xl">{{ server.experience }}</p>
            </div>
        </div>

        <dl v-if="stats.length" class="relative grid grid-cols-2 gap-px border-t border-zinc-800 bg-zinc-800 sm:grid-cols-3 lg:grid-cols-6">
            <div v-for="stat in stats" :key="stat.label" class="flex items-center gap-3 bg-[#0f0c09] px-5 py-4">
                <component :is="stat.icon" :size="18" class="shrink-0 text-blue-400" />
                <div class="min-w-0">
                    <dt class="truncate text-[11px] text-zinc-500">{{ stat.label }}</dt>
                    <dd class="truncate font-display text-sm font-extrabold text-white">{{ stat.value }}</dd>
                </div>
            </div>
        </dl>
    </section>

    <section class="grid items-start gap-5 lg:grid-cols-[1.2fr_1fr]">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-3">
                <h2 class="flex items-center gap-2.5 font-display text-sm font-extrabold uppercase text-white">
                    <CalendarDays :size="18" class="text-blue-400" />
                    Agenda de eventos
                </h2>
                <div class="flex rounded-full border border-zinc-800 bg-black/40 p-1">
                    <button
                        v-for="option in [{ id: 'daily', label: 'Diários' }, { id: 'weekly', label: 'Semanais' }]"
                        :key="option.id"
                        type="button"
                        :class="['rounded-full px-3.5 py-1.5 font-display text-[11px] font-bold uppercase transition-colors', tab === option.id ? 'bg-blue-500 text-[#2b1700]' : 'text-zinc-400 hover:text-white']"
                        @click="tab = option.id"
                    >
                        {{ option.label }}
                    </button>
                </div>
            </div>

            <ul v-if="agenda.length" class="divide-y divide-zinc-800/70">
                <li v-for="event in agenda" :key="`${event.kind}-${event.name}`" class="px-5 py-4">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-display text-sm font-extrabold uppercase text-white">{{ event.name }}</p>
                            <p v-if="event.kind === 'weekly'" class="mt-0.5 text-xs capitalize text-zinc-500">{{ event.days.join(', ') }}</p>
                        </div>
                        <span class="shrink-0 text-right">
                            <span class="block text-[10px] uppercase text-zinc-500">Próximo em</span>
                            <span :class="['font-mono text-sm font-bold tabular-nums', event.diff <= 300 ? 'text-emerald-400' : 'text-blue-400']">{{ event.countdown }}</span>
                        </span>
                    </div>
                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                        <span
                            v-for="time in event.times"
                            :key="time"
                            :class="['rounded-md px-2 py-0.5 font-mono text-xs', time === event.at ? 'bg-blue-400 font-bold text-[#2b1700]' : 'bg-zinc-900 text-zinc-400']"
                        >
                            {{ time }}
                        </span>
                    </div>
                </li>
            </ul>
            <p v-else class="px-5 py-12 text-center text-sm text-zinc-500">Nenhum evento {{ tab === 'daily' ? 'diário' : 'semanal' }} configurado.</p>
            <p class="border-t border-zinc-800 px-5 py-3 text-xs text-zinc-500">Horário de Brasília (UTC−3). Em destaque, a próxima ocorrência.</p>
        </div>

        <div class="card overflow-hidden">
            <h2 class="flex items-center gap-2.5 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4 font-display text-sm font-extrabold uppercase text-white">
                <Terminal :size="18" class="text-blue-400" />
                Comandos do jogo
            </h2>
            <ul v-if="commands.length" class="divide-y divide-zinc-800/70">
                <li v-for="item in commands" :key="item.command" class="flex items-center gap-4 px-5 py-3.5">
                    <button
                        type="button"
                        :title="copied === item.command ? 'Copiado!' : 'Copiar comando'"
                        class="group flex shrink-0 items-center gap-2 rounded-lg border border-zinc-800 bg-black/40 px-3 py-1.5 font-mono text-sm font-bold text-blue-300 transition-colors hover:border-blue-500/50"
                        @click="copy(item.command)"
                    >
                        {{ item.command }}
                        <CopyCheck v-if="copied === item.command" :size="14" class="text-emerald-400" />
                        <Copy v-else :size="14" class="text-zinc-600 group-hover:text-blue-400" />
                    </button>
                    <span class="text-sm text-zinc-400">{{ item.description }}</span>
                </li>
            </ul>
            <p v-else class="px-5 py-12 text-center text-sm text-zinc-500">Nenhum comando cadastrado.</p>
            <p class="border-t border-zinc-800 px-5 py-3 text-xs text-zinc-500">Clique no comando para copiar e cole no chat do jogo.</p>
        </div>
    </section>

    <section v-if="vips.length">
        <SectionTitle title="Vantagens" gold="VIP" subtitle="Compare o que cada plano libera na sua conta." />

        <div class="card overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="px-6 py-4 font-display text-[11px] font-bold uppercase tracking-[0.08em] text-zinc-500">Recurso</th>
                        <th
                            v-for="(plan, index) in plans"
                            :key="plan"
                            :class="[
                                'w-36 px-4 py-4 text-center',
                                index === plans.length - 1 ? 'bg-blue-950/40' : '',
                            ]"
                        >
                            <span :class="['inline-flex items-center gap-1.5 font-display text-sm font-extrabold uppercase', index === plans.length - 1 ? 'text-gold' : index === 0 ? 'text-zinc-400' : 'text-zinc-100']">
                                <Crown v-if="index === plans.length - 1" :size="15" class="text-blue-400" />
                                {{ plan }}
                            </span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/70">
                    <tr v-for="vip in vips" :key="vip.resource" class="hover:bg-zinc-900/40">
                        <td class="px-6 py-3.5 font-semibold text-zinc-200">{{ vip.resource }}</td>
                        <td
                            v-for="(value, index) in vip.values"
                            :key="index"
                            :class="['px-4 py-3.5', index === plans.length - 1 ? 'bg-blue-950/40' : '']"
                        >
                            <span
                                :class="[
                                    'mx-auto flex h-7 w-7 items-center justify-center rounded-full',
                                    value ? 'bg-emerald-500/15 text-emerald-400' : 'bg-zinc-800/80 text-zinc-600',
                                ]"
                                :aria-label="value ? 'Sim' : 'Não'"
                            >
                                <Check v-if="value" :size="15" :stroke-width="3" />
                                <X v-else :size="15" :stroke-width="3" />
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-center">
            <Link :href="route('donation')" class="btn-primary btn-sm">
                <Crown :size="15" />
                Quero ser VIP
            </Link>
        </div>
    </section>
</template>
