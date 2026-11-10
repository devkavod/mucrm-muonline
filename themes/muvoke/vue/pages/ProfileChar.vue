<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { theme_src } from '@mucrm/asset'
import Mark from '../components/Mark.vue'
import { money, portrait } from '../lib/list'

const props = defineProps(['profile', 'classes', 'maps', 'columns'])

const banner = theme_src('images/banner.jpg')
const classId = computed(() => props.profile?.Class)
const leadership = computed(() => [64, 65].includes(Number(classId.value)))

const stats = computed(() => {
    const profile = props.profile
    const columns = props.columns

    return [
        ['Level', profile?.cLevel],
        ['Resets', columns?.resets ? profile?.[columns.resets] : null],
        ['Diário', columns?.resets_daily ? profile?.[columns.resets_daily] : null],
        ['Semanal', columns?.resets_weekly ? profile?.[columns.resets_weekly] : null],
        ['Mensal', columns?.resets_monthly ? profile?.[columns.resets_monthly] : null],
        ['Master reset', columns?.mresets ? profile?.[columns.mresets] : null],
    ].filter(([, value]) => value !== null && value !== undefined)
})

const points = computed(() => [
    ['Força', props.profile?.Strength],
    ['Agilidade', props.profile?.Dexterity],
    ['Vitalidade', props.profile?.Vitality],
    ['Energia', props.profile?.Energy],
    leadership.value ? ['Comando', props.profile?.Leadership] : null,
].filter(Boolean))

const map = computed(() => props.maps?.[props.profile?.MapNumber]?.name || '')
</script>

<template>
    <section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
        <div class="absolute inset-0 bg-cover bg-center opacity-30" :style="{ backgroundImage: `url('${banner}')` }" />
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,10,9,0.97)_0%,rgba(11,10,9,0.8)_60%,rgba(11,10,9,0.5)_100%)]" />

        <div class="relative flex flex-col items-center gap-6 p-6 sm:p-10 md:flex-row">
            <img :src="portrait(profile?.Avatar)" alt="" class="h-32 w-32 shrink-0 rounded-2xl border-2 border-blue-500/50 object-cover shadow-[0_0_40px_-10px_rgba(255,120,28,0.6)]" />
            <div class="min-w-0 text-center md:text-left">
                <p class="eyebrow">{{ classes?.[classId]?.name || 'Personagem' }}</p>
                <h1 class="display mt-2 break-words text-4xl sm:text-5xl">{{ profile?.Name }}</h1>
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2 md:justify-start">
                    <Link v-if="profile?.G_Name" :href="route('profile.show', { type: 'guild', name: profile.G_Name })" class="chip transition-colors hover:border-blue-500/50 hover:text-white">
                        <Mark :svg="profile.mark" class-name="h-4 w-4" />
                        {{ profile.G_Name }}
                    </Link>
                    <span v-if="map" class="chip">{{ map }} · {{ profile?.MapPosX }} × {{ profile?.MapPosY }}</span>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-5 lg:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-head"><h2 class="card-title">Level e resets</h2></div>
            <div class="grid grid-cols-2 gap-3 p-5 sm:grid-cols-3">
                <div v-for="[label, value] in stats" :key="label" class="rounded-2xl border border-zinc-800 bg-black/25 px-4 py-3">
                    <p class="text-xs text-zinc-500">{{ label }}</p>
                    <p class="mt-0.5 font-display text-2xl font-extrabold text-white">{{ money(value) }}</p>
                </div>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="card-head"><h2 class="card-title">Atributos</h2></div>
            <div class="grid grid-cols-2 gap-3 p-5 sm:grid-cols-3">
                <div v-for="[label, value] in points" :key="label" class="rounded-2xl border border-zinc-800 bg-black/25 px-4 py-3">
                    <p class="text-xs text-zinc-500">{{ label }}</p>
                    <p class="mt-0.5 font-display text-2xl font-extrabold text-blue-400">{{ money(value) }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
