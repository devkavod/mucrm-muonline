<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Mark from '../components/Mark.vue'
import Section from '../components/Section.vue'
import { money, portrait } from '../lib/list'

const props = defineProps(['profile', 'classes', 'maps', 'columns'])

const classId = computed(() => props.profile?.Class)
const leadership = computed(() => Number(classId.value) === 64 || Number(classId.value) === 65)

const stats = computed(() => {
    const profile = props.profile
    const columns = props.columns

    return [
        ['Level', profile?.cLevel],
        ['Resets', columns?.resets ? profile?.[columns.resets] : null],
        ['Diário', columns?.resets_daily ? profile?.[columns.resets_daily] : null],
        ['Semanal', columns?.resets_weekly ? profile?.[columns.resets_weekly] : null],
        ['Mensal', columns?.resets_monthly ? profile?.[columns.resets_monthly] : null],
        ['Master Reset', columns?.mresets ? profile?.[columns.mresets] : null],
    ]
})

const points = computed(() => [
    ['Força', props.profile?.Strength],
    ['Agilidade', props.profile?.Dexterity],
    ['Vitalidade', props.profile?.Vitality],
    ['Energia', props.profile?.Energy],
])

const location = computed(() => `${props.maps?.[props.profile?.MapNumber]?.name || ''} [${props.profile?.MapPosX}x${props.profile?.MapPosY}]`)
</script>

<template>
    <Section :title="profile?.Name || 'Personagem'">
        <div class="border-b border-zinc-900 bg-zinc-900/40 p-6">
            <div class="flex flex-col items-center gap-6 md:flex-row">
                <div class="relative shrink-0">
                    <img :src="portrait(profile?.Avatar)" alt="" class="h-28 w-28 object-contain" />
                    <Link v-if="profile?.G_Name" :href="route('profile.show', { type: 'guild', name: profile.G_Name })" class="absolute -bottom-2 left-1/2 flex -translate-x-1/2 items-center gap-1.5 whitespace-nowrap rounded border border-zinc-800 bg-zinc-900/90 px-2 py-1 text-[11px] text-zinc-200">
                        <Mark :svg="profile.mark" class-name="h-4 w-4" />
                        <span>{{ profile.G_Name }}</span>
                    </Link>
                </div>
                <div class="grid w-full flex-1 grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="flex flex-col justify-center rounded border border-zinc-800/60 bg-zinc-900/50 p-3">
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Classe</span>
                        <span class="mt-0.5 text-sm font-semibold text-zinc-100">{{ classes?.[classId]?.name }}</span>
                    </div>
                    <div class="flex flex-col justify-center rounded border border-zinc-800/60 bg-zinc-900/50 p-3">
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Localização</span>
                        <span class="mt-0.5 text-sm font-semibold text-zinc-100">{{ location }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="space-y-6 p-6">
            <div>
                <h3 class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                    <span class="h-px w-4 bg-zinc-800" />
                    Estatísticas de Reset &amp; Nível
                </h3>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <div v-for="[label, value] in stats" :key="label" class="rounded border border-zinc-900 bg-zinc-900/30 p-3">
                        <p class="text-[10px] font-semibold uppercase text-zinc-500">{{ label }}</p>
                        <p class="mt-1 text-lg font-bold text-zinc-100">{{ money(value) }}</p>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="mb-3 flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-zinc-500">
                    <span class="h-px w-4 bg-zinc-800" />
                    Pontos de Atributos
                </h3>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                    <div v-for="[label, value] in points" :key="label" class="rounded border border-zinc-900 bg-zinc-900/30 p-3.5">
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-zinc-500">{{ label }}</span>
                        <p class="mt-1 text-xl font-bold text-zinc-100">{{ money(value) }}</p>
                    </div>
                    <div v-if="leadership" class="col-span-2 flex items-center justify-between rounded border border-zinc-800/80 bg-zinc-900/40 p-3.5 sm:col-span-4">
                        <div>
                            <span class="block text-[10px] font-semibold uppercase tracking-widest text-zinc-400">Autoridade Real</span>
                            <span class="text-xs text-zinc-500">Comando (Dark Lord)</span>
                        </div>
                        <p class="text-2xl font-bold text-zinc-100">{{ money(profile?.Leadership) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </Section>
</template>
