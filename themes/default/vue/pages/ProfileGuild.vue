<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Mark from '../components/Mark.vue'
import Section from '../components/Section.vue'
import { money } from '../lib/list'

const props = defineProps(['profile', 'classes'])

const members = computed(() => (Array.isArray(props.profile?.members) ? props.profile.members : []))

function role(status) {
    const value = Number(status || 0)

    if (value >= 128) {
        return 'master'
    }

    if (value >= 64) {
        return 'assistant'
    }

    return 'member'
}
</script>

<template>
    <Section :title="profile?.G_Name || 'Guild'">
        <div class="border-b border-zinc-900 bg-zinc-900/50 p-6">
            <div class="flex flex-col items-center gap-8 md:flex-row">
                <Mark :svg="profile?.mark" class-name="h-32 w-32" />
                <div class="grid w-full flex-1 grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded border border-zinc-800/50 bg-zinc-900/30 p-3">
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Guild Master</span>
                        <Link :href="route('profile.show', { type: 'char', name: profile?.G_Master })" class="font-semibold text-zinc-200 hover:text-white">{{ profile?.G_Master }}</Link>
                    </div>
                    <div class="rounded border border-zinc-800/50 bg-zinc-900/30 p-3">
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Score da Guild</span>
                        <span class="font-semibold text-zinc-200">{{ profile?.G_Score }}</span>
                    </div>
                    <div class="rounded border border-zinc-800/50 bg-zinc-900/30 p-3">
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Membros</span>
                        <span class="font-semibold text-zinc-200">{{ profile?.TotalMembers }}</span>
                    </div>
                    <div class="rounded border border-zinc-800/50 bg-zinc-900/30 p-3">
                        <span class="block text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Total de Resets</span>
                        <span class="font-semibold text-zinc-200">{{ profile?.TotalResets }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="flex items-center gap-2 text-[11px] font-semibold uppercase tracking-widest text-zinc-500">
                    <span class="h-px w-8 bg-zinc-800" />
                    Membros da Aliança
                </h3>
                <span class="text-[10px] font-semibold uppercase text-zinc-600">Total Resets: {{ profile?.TotalResets }}</span>
            </div>
            <table class="w-full border-collapse text-left">
                <thead>
                    <tr class="border-b border-zinc-900 text-[10px] font-semibold uppercase text-zinc-500">
                        <th class="px-4 py-3">Personagem</th>
                        <th class="px-4 py-3 text-center">Cargo</th>
                        <th class="px-4 py-3 text-center">Level</th>
                        <th class="px-4 py-3 text-right">Resets</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-900/50">
                    <tr v-for="member in members" :key="member.Name">
                        <td class="px-4 py-3">
                            <Link :href="route('profile.show', { type: 'char', name: member.Name })" class="font-semibold text-zinc-300 hover:text-white">{{ member.Name }}</Link>
                            <span class="block text-[9px] leading-none text-zinc-600">{{ classes?.[member.Class]?.short_name }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span v-if="role(member.G_Status) === 'master'" class="inline-block rounded-full border border-red-900/30 bg-red-950/30 px-2 py-0.5 text-[9px] font-semibold uppercase text-red-500">Guild Master</span>
                            <span v-else-if="role(member.G_Status) === 'assistant'" class="inline-block rounded-full border border-zinc-700 bg-zinc-800 px-2 py-0.5 text-[9px] font-semibold uppercase text-zinc-400">Assistente</span>
                            <span v-else class="text-[9px] font-semibold uppercase text-zinc-600">Membro</span>
                        </td>
                        <td class="px-4 py-3 text-center text-sm font-semibold text-zinc-400">{{ member.cLevel }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-zinc-100">{{ money(member.Resets) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </Section>
</template>
