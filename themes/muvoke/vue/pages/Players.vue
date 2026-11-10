<script setup>
import { computed, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import Mark from '../components/Mark.vue'
import PageHeader from '../components/PageHeader.vue'
import { money } from '../lib/list'

const props = defineProps(['players_online', 'classes', 'maps', 'vip'])

const players = computed(() => (Array.isArray(props.players_online) ? props.players_online : []))

const search = ref('')

const list = computed(() => {
    const term = search.value.trim().toLowerCase()

    if (!term) {
        return players.value
    }

    return players.value.filter((player) => [player.name, player.guild, props.classes?.[player.class]?.name, props.maps?.[player.mapnumber]?.name]
        .some((value) => String(value || '').toLowerCase().includes(term)))
})
</script>

<template>
    <PageHeader eyebrow="Agora no jogo" title="Jogadores" gold="online" subtitle="Quem está conectado neste momento, com classe, level, mapa e guild.">
        <div class="rounded-2xl border border-white/10 bg-black/55 px-7 py-4 text-center backdrop-blur-sm">
            <p class="text-[11px] uppercase text-zinc-400">Online</p>
            <p class="mt-1 flex items-center justify-center gap-2 font-display text-3xl font-extrabold text-white">
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.9)]" />
                {{ money(players.length) }}
            </p>
        </div>
    </PageHeader>

    <section class="card overflow-hidden">
        <div class="card-head">
            <h2 class="card-title">Lista de jogadores</h2>
            <input v-model="search" type="search" placeholder="Buscar nome, guild, classe ou mapa" class="input w-full py-2 sm:w-72" />
        </div>

        <div v-if="list.length" class="overflow-x-auto">
            <table class="table min-w-[760px]">
                <thead>
                    <tr>
                        <th>Personagem</th>
                        <th>Classe</th>
                        <th class="text-center">Level</th>
                        <th>Localização</th>
                        <th>Guild</th>
                        <th>Conta</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="player in list" :key="`${player.name}-${player.servername}`">
                        <td>
                            <Link :href="route('profile.show', { type: 'char', name: player.name })" class="font-semibold text-white hover:text-blue-300">{{ player.name }}</Link>
                            <span v-if="player.servername" class="block text-xs text-zinc-500">{{ player.servername }}</span>
                        </td>
                        <td>{{ classes?.[player.class]?.name || '—' }}</td>
                        <td class="text-center font-display font-bold text-white">{{ player.level }}</td>
                        <td>
                            {{ maps?.[player.mapnumber]?.name || '—' }}
                            <span class="block text-xs text-zinc-500">{{ player.mapx }} × {{ player.mapy }}</span>
                        </td>
                        <td>
                            <Link v-if="player.guild" :href="route('profile.show', { type: 'guild', name: player.guild })" class="flex items-center gap-2 hover:text-blue-300">
                                <Mark :svg="player.mark" class-name="h-5 w-5" />
                                {{ player.guild }}
                            </Link>
                            <span v-else class="text-zinc-700">—</span>
                        </td>
                        <td>
                            <span :class="Number(player.vip) === 0 ? 'chip' : 'chip-gold'">{{ vip?.[player.vip] || '—' }}</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-else class="p-5">
            <p class="empty">{{ players.length ? 'Nenhum jogador encontrado para essa busca.' : 'Nenhum jogador online no momento.' }}</p>
        </div>
    </section>
</template>
