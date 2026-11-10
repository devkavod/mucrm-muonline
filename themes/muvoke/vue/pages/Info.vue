<script setup>
import { computed, nextTick, onMounted, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { Check, Copy, CopyCheck, Crown, X } from 'lucide-vue-next'
import PageHeader from '../components/PageHeader.vue'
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

const online = computed(() => shell.value.online || [])
const total = computed(() => online.value.reduce((sum, row) => sum + (Number(row.total) || 0), 0))
const peak = computed(() => Math.max(1, ...online.value.map((row) => Number(row.total) || 0)))
const isOnline = computed(() => server.value.status === undefined || Number(server.value.status) === 1)

const facts = computed(() => [
    { label: 'Servidor', value: server.value.name },
    { label: 'Versão', value: server.value.version },
    { label: 'Experiência', value: server.value.experience, gold: true },
    { label: 'Drop', value: server.value.bug_bless },
    { label: 'Level máximo', value: server.value.max_level },
    { label: 'Pontos máximos', value: server.value.max_points ? money(server.value.max_points) : '' },
    { label: 'Tipo de reset', value: String(server.value.type_reset || '').trim() },
].filter((row) => row.value))

const { dailyList, weeklyList } = useEventClock(
    () => shell.value.events?.daily,
    () => shell.value.events?.weekly,
)

const tabs = [
    { id: 'servidores', label: 'Servidores' },
    { id: 'eventos', label: 'Eventos' },
    { id: 'comandos', label: 'Comandos' },
    { id: 'vip', label: 'Vantagens VIP' },
]

const tab = ref('servidores')
const panel = ref(null)

function choose(id, scroll = false) {
    tab.value = id
    window.history.replaceState(window.history.state, '', `#${id}`)

    if (scroll) {
        nextTick(() => panel.value?.scrollIntoView({ behavior: 'smooth', block: 'start' }))
    }
}

/* Link direto (ex.: botão "Eventos automáticos" da home → /info#eventos). */
onMounted(() => {
    const hash = window.location.hash.replace('#', '')

    if (tabs.some((item) => item.id === hash)) {
        choose(hash, true)
    }
})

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
    <PageHeader eyebrow="Informações gerais" title="Conheça o" :gold="name" subtitle="Configurações, servidores online, eventos automáticos, comandos e vantagens VIP.">
        <div class="flex flex-wrap gap-3">
            <div class="rounded-2xl border border-white/10 bg-black/55 px-6 py-4 text-center backdrop-blur-sm">
                <p class="text-[11px] uppercase text-zinc-400">Status</p>
                <p :class="['mt-1 flex items-center justify-center gap-2 font-display text-lg font-extrabold', isOnline ? 'text-emerald-400' : 'text-blood-300']">
                    <span :class="['h-2 w-2 rounded-full', isOnline ? 'bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]' : 'bg-blood-400']" />
                    {{ isOnline ? 'Online' : 'Offline' }}
                </p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-black/55 px-6 py-4 text-center backdrop-blur-sm">
                <p class="text-[11px] uppercase text-zinc-400">Jogadores</p>
                <p class="mt-1 font-display text-lg font-extrabold text-white">{{ money(total) }}</p>
            </div>
            <div v-if="server.experience" class="rounded-2xl border border-blue-500/30 bg-black/55 px-6 py-4 text-center backdrop-blur-sm">
                <p class="text-[11px] uppercase text-zinc-400">Experiência</p>
                <p class="display text-gold mt-1 text-lg">{{ server.experience }}</p>
            </div>
        </div>
    </PageHeader>

    <div ref="panel" class="scroll-mt-24 space-y-5">
        <div class="flex justify-center">
            <div class="tabs" role="tablist">
                <button
                    v-for="item in tabs"
                    :key="item.id"
                    type="button"
                    role="tab"
                    :aria-selected="tab === item.id"
                    :class="tab === item.id ? 'tab-on' : 'tab'"
                    @click="choose(item.id)"
                >
                    {{ item.label }}
                </button>
            </div>
        </div>

        <!-- Servidores -->
        <div v-if="tab === 'servidores'" class="grid items-start gap-5 lg:grid-cols-2">
            <div class="card overflow-hidden">
                <div class="card-head"><h2 class="card-title">Configuração</h2></div>
                <dl class="divide-y divide-zinc-800/70">
                    <div v-for="row in facts" :key="row.label" class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm">
                        <dt class="text-zinc-400">{{ row.label }}</dt>
                        <dd :class="['font-display font-bold', row.gold ? 'text-blue-400' : 'text-white']">{{ row.value }}</dd>
                    </div>
                </dl>
            </div>

            <div class="card overflow-hidden">
                <div class="card-head">
                    <h2 class="card-title">Servidores</h2>
                    <span class="chip-ok">{{ money(total) }} online</span>
                </div>
                <ul v-if="online.length" class="space-y-5 p-5">
                    <li v-for="row in online" :key="row.name">
                        <div class="flex items-center justify-between text-sm">
                            <span class="font-semibold text-zinc-100">{{ row.name }}</span>
                            <span class="font-display font-bold text-white">{{ money(row.total) }} <span class="text-xs font-semibold text-zinc-500">online</span></span>
                        </div>
                        <div class="mt-2 h-2 overflow-hidden rounded-full bg-zinc-800">
                            <div class="h-full rounded-full bg-gradient-to-r from-blood-500 via-blue-500 to-blue-300" :style="{ width: `${Math.round(((Number(row.total) || 0) / peak) * 100)}%` }" />
                        </div>
                    </li>
                </ul>
                <p v-else class="px-5 py-12 text-center text-sm text-zinc-500">Nenhum servidor listado no momento.</p>
                <div class="border-t border-zinc-800 p-4">
                    <Link :href="route('players.online')" class="btn-primary btn-sm w-full">Ver jogadores online</Link>
                </div>
            </div>
        </div>

        <!-- Eventos -->
        <div v-else-if="tab === 'eventos'" class="space-y-5">
            <div v-for="group in [{ label: 'Eventos diários', list: dailyList }, { label: 'Eventos semanais', list: weeklyList }]" :key="group.label" class="card overflow-hidden">
                <div class="card-head">
                    <h2 class="card-title">{{ group.label }}</h2>
                    <span class="text-xs text-zinc-500">Horário de Brasília (UTC−3)</span>
                </div>
                <div v-if="group.list.length" class="grid gap-px bg-zinc-800/70 md:grid-cols-2">
                    <article v-for="event in group.list" :key="`${event.kind}-${event.name}`" class="bg-panel p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h3 class="truncate font-display text-base font-extrabold uppercase text-white">{{ event.name }}</h3>
                                <p v-if="event.kind === 'weekly'" class="mt-0.5 text-xs capitalize text-zinc-500">{{ event.days.join(', ') }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <span v-if="event.diff <= 300" class="chip-ok">Começando</span>
                                <p :class="['font-mono text-sm font-bold tabular-nums', event.diff <= 300 ? 'mt-1 text-emerald-400' : 'text-blue-400']">{{ event.countdown }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            <span
                                v-for="time in event.times"
                                :key="time"
                                :class="['rounded-md px-2 py-0.5 font-mono text-xs', time === event.at ? 'bg-gradient-to-b from-[#ffc24a] to-[#ff7a1a] font-bold text-[#2a0c00]' : 'bg-zinc-900 text-zinc-400']"
                            >
                                {{ time }}
                            </span>
                        </div>
                    </article>
                </div>
                <p v-else class="px-5 py-10 text-center text-sm text-zinc-500">Nenhum evento configurado.</p>
            </div>
        </div>

        <!-- Comandos -->
        <div v-else-if="tab === 'comandos'" class="card overflow-hidden">
            <div class="card-head">
                <h2 class="card-title">Comandos do jogo</h2>
                <span class="text-xs text-zinc-500">Clique para copiar</span>
            </div>
            <ul v-if="commands.length" class="divide-y divide-zinc-800/70">
                <li v-for="item in commands" :key="item.command" class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:gap-5">
                    <button
                        type="button"
                        :title="copied === item.command ? 'Copiado!' : 'Copiar comando'"
                        class="group flex shrink-0 items-center gap-2 self-start rounded-lg border border-zinc-800 bg-black/40 px-3 py-1.5 font-mono text-sm font-bold text-blue-300 transition-colors hover:border-blue-500/50 sm:min-w-40"
                        @click="copy(item.command)"
                    >
                        {{ item.command }}
                        <CopyCheck v-if="copied === item.command" :size="14" class="ml-auto text-emerald-400" />
                        <Copy v-else :size="14" class="ml-auto text-zinc-600 group-hover:text-blue-400" />
                    </button>
                    <span class="text-sm text-zinc-300">{{ item.description }}</span>
                </li>
            </ul>
            <p v-else class="px-5 py-12 text-center text-sm text-zinc-500">Nenhum comando cadastrado.</p>
        </div>

        <!-- VIP -->
        <div v-else class="space-y-5">
            <div class="card overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-zinc-800">
                            <th class="px-6 py-4 font-display text-[11px] font-bold uppercase text-zinc-500">Recurso</th>
                            <th v-for="(plan, index) in plans" :key="plan" :class="['w-36 px-4 py-4 text-center', index === plans.length - 1 ? 'bg-blue-950/50' : '']">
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
                            <td v-for="(value, index) in vip.values" :key="index" :class="['px-4 py-3.5', index === plans.length - 1 ? 'bg-blue-950/50' : '']">
                                <span
                                    :class="['mx-auto flex h-7 w-7 items-center justify-center rounded-full', value ? 'bg-emerald-500/15 text-emerald-400' : 'bg-zinc-800/80 text-zinc-600']"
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
            <div class="text-center">
                <Link :href="route('donation')" class="btn-primary">Quero ser VIP</Link>
            </div>
        </div>
    </div>
</template>
