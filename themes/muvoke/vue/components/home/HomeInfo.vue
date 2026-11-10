<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { ArrowRight, Server, ShieldCheck, Users } from 'lucide-vue-next'
import SectionTitle from '../SectionTitle.vue'
import { money } from '../../lib/list'

const props = defineProps({
    server: { type: Object, default: () => ({}) },
    online: { type: Array, default: () => [] },
    staff: { type: Array, default: () => [] },
})

const facts = computed(() => [
    { label: 'Servidor', value: props.server?.name },
    { label: 'Versão', value: props.server?.version },
    { label: 'Experiência', value: props.server?.experience },
    { label: 'Drop', value: props.server?.drop },
    { label: 'Level máximo', value: props.server?.max_level },
    { label: 'Pontos máximos', value: props.server?.max_points },
    { label: 'Tipo de reset', value: props.server?.type_reset },
].filter((row) => row.value))

const total = computed(() => props.online.reduce((sum, row) => sum + (Number(row.total) || 0), 0))
const peak = computed(() => Math.max(1, ...props.online.map((row) => Number(row.total) || 0)))

function offline(member) {
    return String(member.status).toLowerCase() === 'offline'
}
</script>

<template>
    <section id="informacoes" class="scroll-mt-32 px-4 py-12 sm:px-6">
        <div class="mx-auto max-w-[1400px]">
            <SectionTitle title="Informações do" gold="servidor" subtitle="Configuração principal, jogadores conectados e a equipe que cuida do servidor." />

            <div class="grid items-start gap-5 lg:grid-cols-3">
                <div class="card overflow-hidden">
                    <h3 class="flex items-center gap-2.5 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4 font-display text-sm font-extrabold uppercase text-white">
                        <Server :size="18" class="text-blue-400" />
                        Configuração
                    </h3>
                    <dl class="divide-y divide-zinc-800/70">
                        <div v-for="row in facts" :key="row.label" class="flex items-center justify-between gap-4 px-5 py-3 text-sm">
                            <dt class="text-zinc-400">{{ row.label }}</dt>
                            <dd class="font-display font-bold text-white">{{ row.value }}</dd>
                        </div>
                    </dl>
                    <div class="border-t border-zinc-800 p-4">
                        <Link :href="route('info')" class="btn-ghost btn-sm w-full">Todas as informações <ArrowRight :size="15" /></Link>
                    </div>
                </div>

                <div class="card overflow-hidden">
                    <h3 class="flex items-center justify-between gap-2.5 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4 font-display text-sm font-extrabold uppercase text-white">
                        <span class="flex items-center gap-2.5"><Users :size="18" class="text-blue-400" /> Online agora</span>
                        <span class="flex items-center gap-1.5 text-emerald-400">
                            <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]" />
                            {{ money(total) }}
                        </span>
                    </h3>
                    <ul v-if="online.length" class="space-y-4 p-5">
                        <li v-for="row in online" :key="row.name">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-zinc-300">{{ row.name }}</span>
                                <span class="font-display font-bold text-white">{{ money(row.total) }}</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-zinc-800">
                                <div class="h-full rounded-full bg-gradient-to-r from-blue-600 to-blue-300" :style="{ width: `${Math.round(((Number(row.total) || 0) / peak) * 100)}%` }" />
                            </div>
                        </li>
                    </ul>
                    <p v-else class="px-5 py-10 text-center text-sm text-zinc-500">Nenhum servidor listado.</p>
                    <div class="border-t border-zinc-800 p-4">
                        <Link :href="route('players.online')" class="btn-ghost btn-sm w-full">Ver jogadores online <ArrowRight :size="15" /></Link>
                    </div>
                </div>

                <div class="card overflow-hidden">
                    <h3 class="flex items-center gap-2.5 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4 font-display text-sm font-extrabold uppercase text-white">
                        <ShieldCheck :size="18" class="text-blue-400" />
                        Equipe
                    </h3>
                    <ul v-if="staff.length" class="divide-y divide-zinc-800/70">
                        <li v-for="member in staff" :key="member.name" class="flex items-center justify-between px-5 py-3 text-sm">
                            <span class="font-semibold text-zinc-100">{{ member.name }}</span>
                            <span :class="['flex items-center gap-1.5 text-xs capitalize', offline(member) ? 'text-zinc-500' : 'text-emerald-400']">
                                <span :class="['h-1.5 w-1.5 rounded-full', offline(member) ? 'bg-zinc-600' : 'bg-emerald-400']" />
                                {{ member.status }}
                            </span>
                        </li>
                    </ul>
                    <p v-else class="px-5 py-10 text-center text-sm text-zinc-500">Nenhum membro ativo.</p>
                </div>
            </div>
        </div>
    </section>
</template>
