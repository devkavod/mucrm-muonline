<script setup>
import { computed } from 'vue'
import Section from '../components/Section.vue'
import { money } from '../lib/list'

const props = defineProps(['server'])

const yes = 'text-center text-xs font-semibold text-emerald-400'
const no = 'text-center text-xs font-semibold text-red-500'

const rows = computed(() => [
    ['Nome', props.server?.name],
    ['Versão', props.server?.version],
    ['Experiência', props.server?.experience],
    ['Bug Bless', props.server?.bug_bless],
    ['Pontos Máximos', money(props.server?.max_points)],
])

const events = [
    { name: 'Blood Castle', detail: 'Invasão diária a cada 2 horas', status: 'Online', tone: 'text-emerald-400' },
    { name: 'Castle Siege', detail: 'Disputa pelo trono de Loren', status: 'Sábado 16h', tone: 'text-blue-400' },
    { name: 'Chaos Castle', detail: 'Batalha de sobrevivência solo', status: 'Online', tone: 'text-emerald-400' },
]

const vips = [
    { resource: 'Alterar Nickname', free: 'Não', silver: 'Sim', gold: 'Sim' },
    { resource: 'Resets Acumulativos', free: 'Sim', silver: 'Sim', gold: 'Sim' },
    { resource: 'Master Reset', free: 'Não', silver: 'Não', gold: 'Sim' },
]

function cell(value) {
    return value === 'Sim' ? yes : no
}
</script>

<template>
    <Section title="Informações Gerais">
        <div class="space-y-3 p-3">
            <div class="grid grid-cols-1 gap-3 lg:grid-cols-2">
                <div class="space-y-1.5">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Servidor</h2>
                    <div class="space-y-1.5 rounded border border-zinc-900 bg-zinc-900/90 p-2">
                        <div v-for="[label, value] in rows" :key="label" class="flex items-center justify-between rounded border border-zinc-800 bg-zinc-950 px-2 py-1.5 text-xs">
                            <span class="text-zinc-400">{{ label }}:</span>
                            <span :class="label === 'Experiência' ? 'font-semibold text-blue-400' : 'font-medium text-white'">{{ value }}</span>
                        </div>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Eventos Principais</h2>
                    <div class="space-y-1.5 rounded border border-zinc-900 bg-zinc-900/90 p-2">
                        <div v-for="event in events" :key="event.name" class="flex items-center justify-between rounded border border-zinc-800 bg-zinc-950 px-2 py-1.5 text-xs">
                            <div class="mr-2 min-w-0">
                                <span class="block font-medium text-white">{{ event.name }}</span>
                                <span class="text-zinc-500">{{ event.detail }}</span>
                            </div>
                            <span :class="`shrink-0 font-semibold uppercase tracking-wider ${event.tone}`">{{ event.status }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-1.5 pt-1">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Tabela Comparativa VIP</h2>
                <div class="overflow-hidden rounded border border-zinc-900 bg-zinc-900/90">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-zinc-900 bg-zinc-950">
                            <tr>
                                <th class="px-3 py-2 uppercase tracking-wider text-zinc-400">Recurso</th>
                                <th class="w-24 px-3 py-2 text-center uppercase tracking-wider text-zinc-400">Free</th>
                                <th class="w-24 border-x border-zinc-900 px-3 py-2 text-center uppercase tracking-wider text-zinc-300">Silver</th>
                                <th class="w-24 px-3 py-2 text-center uppercase tracking-wider text-blue-400">Gold</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-900">
                            <tr v-for="vip in vips" :key="vip.resource">
                                <td class="px-3 py-2 font-medium text-zinc-300">{{ vip.resource }}</td>
                                <td :class="`px-3 py-2 ${cell(vip.free)}`">{{ vip.free }}</td>
                                <td :class="`border-x border-zinc-900 px-3 py-2 ${cell(vip.silver)}`">{{ vip.silver }}</td>
                                <td :class="`px-3 py-2 ${cell(vip.gold)}`">{{ vip.gold }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="space-y-1.5 pt-1">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Comandos Principais</h2>
                <div class="overflow-hidden rounded border border-zinc-900 bg-zinc-900/90">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-zinc-900 bg-zinc-950">
                            <tr>
                                <th class="px-3 py-2 uppercase tracking-wider text-zinc-400">Comando</th>
                                <th class="px-3 py-2 uppercase tracking-wider text-zinc-400">Descrição</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-3 py-2 font-medium text-zinc-300">/online</td>
                                <td class="px-3 py-2 font-semibold text-zinc-500">Verifica se o servidor está online</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </Section>
</template>
