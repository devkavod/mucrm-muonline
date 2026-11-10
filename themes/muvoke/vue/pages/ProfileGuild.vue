<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { theme_src } from '@mucrm/asset'
import Mark from '../components/Mark.vue'
import { money } from '../lib/list'

const props = defineProps(['profile', 'classes'])

const banner = theme_src('images/banner.jpg')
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

const facts = computed(() => [
    ['Score', props.profile?.G_Score],
    ['Membros', props.profile?.TotalMembers],
    ['Total de resets', props.profile?.TotalResets],
])
</script>

<template>
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
        <div class="absolute inset-0 bg-cover bg-center opacity-30" :style="{ backgroundImage: `url('${banner}')` }" />
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,10,9,0.97)_0%,rgba(11,10,9,0.8)_60%,rgba(11,10,9,0.5)_100%)]" />

        <div class="relative flex flex-col items-center gap-8 p-6 sm:p-10 md:flex-row">
            <div class="flex h-36 w-36 shrink-0 items-center justify-center rounded-3xl border-2 border-blue-500/50 bg-black/50 p-3 shadow-[0_0_40px_-10px_rgba(255,120,28,0.6)]">
                <Mark :svg="profile?.mark" class-name="h-full w-full overflow-hidden rounded-xl" />
            </div>
            <div class="min-w-0 flex-1 text-center md:text-left">
                <p class="eyebrow">Guild</p>
                <h1 class="display mt-2 break-words text-4xl sm:text-5xl">{{ profile?.G_Name }}</h1>
                <p class="mt-3 text-sm text-zinc-400">
                    Guild Master
                    <Link :href="route('profile.show', { type: 'char', name: profile?.G_Master })" class="font-display font-extrabold text-white hover:text-blue-300">{{ profile?.G_Master }}</Link>
                </p>
            </div>
            <dl class="grid w-full grid-cols-3 gap-2 md:w-auto">
                <div v-for="[label, value] in facts" :key="label" class="rounded-2xl border border-white/10 bg-black/55 px-4 py-3 text-center backdrop-blur-sm">
                    <dt class="text-[11px] text-zinc-400">{{ label }}</dt>
                    <dd class="mt-0.5 font-display text-xl font-extrabold text-white">{{ money(value) }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <section class="card overflow-hidden">
        <div class="card-head">
            <h2 class="card-title">Membros</h2>
            <span class="chip">{{ members.length }}</span>
        </div>
        <div v-if="members.length" class="overflow-x-auto">
            <table class="table min-w-[520px]">
                <thead>
                    <tr>
                        <th>Personagem</th>
                        <th class="text-center">Cargo</th>
                        <th class="text-center">Level</th>
                        <th class="text-right">Resets</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="member in members" :key="member.Name">
                        <td>
                            <Link :href="route('profile.show', { type: 'char', name: member.Name })" class="font-semibold text-white hover:text-blue-300">{{ member.Name }}</Link>
                            <span class="block text-xs text-zinc-500">{{ classes?.[member.Class]?.name }}</span>
                        </td>
                        <td class="text-center">
                            <span v-if="role(member.G_Status) === 'master'" class="chip-gold">Guild Master</span>
                            <span v-else-if="role(member.G_Status) === 'assistant'" class="chip">Assistente</span>
                            <span v-else class="text-xs text-zinc-500">Membro</span>
                        </td>
                        <td class="text-center font-display font-bold text-zinc-200">{{ member.cLevel }}</td>
                        <td class="text-right font-display font-extrabold text-white">{{ money(member.Resets) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div v-else class="p-5"><p class="empty">Esta guild ainda não tem membros listados.</p></div>
    </section>
</template>
