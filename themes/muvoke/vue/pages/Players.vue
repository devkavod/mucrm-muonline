<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Mark from '../components/Mark.vue'
import Section from '../components/Section.vue'

const props = defineProps(['players_online', 'classes', 'maps', 'vip'])

const players = computed(() => (Array.isArray(props.players_online) ? props.players_online : []))
</script>

<template>
    <Section title="Jogadores Online">
        <div class="overflow-x-auto p-2">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr>
                        <th class="p-2">Personagem</th>
                        <th class="p-2">Classe</th>
                        <th class="p-2">Level</th>
                        <th class="p-2">Mapa/Localização</th>
                        <th class="p-2">Guild</th>
                        <th class="p-2">Tipo de Conta</th>
                    </tr>
                </thead>
                <tbody>
                    <template v-if="players.length">
                        <tr v-for="player in players" :key="`${player.name}-${player.servername}`" class="border-b-2 border-zinc-800 bg-zinc-900">
                            <td class="p-2">
                                <Link :href="route('profile.show', { type: 'char', name: player.name })" class="flex items-center gap-2 text-blue-400 hover:text-blue-600">
                                    {{ player.name }} <span class="text-zinc-600">- {{ player.servername }}</span>
                                </Link>
                            </td>
                            <td class="p-2">{{ classes?.[player.class]?.name }}</td>
                            <td class="p-2">{{ player.level }}</td>
                            <td class="p-2">{{ maps?.[player.mapnumber]?.name }} | {{ player.mapx }} x {{ player.mapy }}</td>
                            <td class="p-2">
                                <Link v-if="player.guild && player.mark" :href="route('profile.show', { type: 'guild', name: player.guild })" class="flex items-center gap-2 text-blue-400 hover:text-blue-600">
                                    <Mark :svg="player.mark" class-name="h-4 w-4" />
                                    {{ player.guild }}
                                </Link>
                                <template v-else>—</template>
                            </td>
                            <td :class="`p-2 ${Number(player.vip) === 0 ? 'text-red-500' : 'text-green-500'}`">{{ vip?.[player.vip] }}</td>
                        </tr>
                    </template>
                    <tr v-else>
                        <td colspan="6" class="p-4 text-center">Nenhum jogador online</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </Section>
</template>
