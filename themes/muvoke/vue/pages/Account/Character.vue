<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Page from '../../components/Page.vue'
import { portrait } from '../../lib/list'

const props = defineProps(['character', 'classes', 'maps', 'columns', 'actions'])

const name = computed(() => props.character?.Name)

const leadership = computed(() => {
    const character = props.character

    return Number(character?.Class) === 64 || Number(character?.class) === 64 || Number(character?.Class) === 65 || Number(character?.class) === 65
})

const links = computed(() => [
    [props.actions?.avatar, 'user.character.profile.avatar', 'Avatar'],
    [props.actions?.nickname, 'user.character.profile.nickname', 'Nickname'],
    [props.actions?.classe, 'user.character.profile.classe', 'Classe'],
    [props.actions?.move, 'user.character.profile.move', 'Mover'],
].filter(([enabled]) => enabled))

const stats = computed(() => [
    ['Força', props.character?.Strength],
    ['Agilidade', props.character?.Dexterity],
    ['Vitalidade', props.character?.Vitality],
    ['Energia', props.character?.Energy],
])

const lines = computed(() => {
    const character = props.character
    const columns = props.columns

    return [
        { label: 'Resets Totais', value: columns?.resets ? character?.[columns.resets] : null, tone: 'text-zinc-100' },
        { label: 'Master Resets', value: columns?.mresets ? character?.[columns.mresets] : null, tone: 'text-amber-500' },
        { label: 'Pontos de Assassinato (PK)', value: columns?.pk ? `${character?.[columns.pk]} kills` : null, tone: 'text-rose-500' },
        { label: 'Status de Herói', value: columns?.hero ? character?.[columns.hero] : null, tone: 'text-sky-500' },
    ]
})

const button = 'flex items-center justify-center rounded border border-zinc-700 bg-zinc-800 px-2.5 py-2 text-center text-sm text-zinc-100 hover:bg-zinc-700'
</script>

<template>
    <Page title="Gerenciar Personagem" :back="route('user.panel')">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <div class="space-y-4 lg:col-span-4">
                <div class="flex flex-col items-center rounded border border-zinc-800 bg-zinc-900 p-6">
                    <img :src="portrait(character?.Avatar)" alt="" class="h-40 w-40 object-contain" />
                    <h2 class="mt-4 text-xl font-bold tracking-tight text-zinc-100">{{ name }}</h2>
                    <span class="mt-2 inline-block rounded-full border border-zinc-800 bg-zinc-950 px-3 py-1 text-xs text-zinc-300">{{ classes?.[character?.Class]?.name }}</span>
                </div>
                <div class="rounded border border-zinc-800 bg-zinc-900/50 p-4">
                    <p class="text-[10px] font-bold uppercase text-zinc-600">Localização Atual</p>
                    <p class="mt-1 text-sm font-medium text-zinc-300">{{ maps?.[character?.MapNumber]?.name }} <span class="text-xs text-zinc-500">[{{ character?.MapPosX }}x{{ character?.MapPosY }}]</span></p>
                </div>
            </div>
            <div class="space-y-6 lg:col-span-8">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Atributos Base</h2>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                    <div v-for="[label, value] in stats" :key="label" class="rounded border border-zinc-800 bg-zinc-900 p-3 text-center">
                        <p class="text-[10px] font-black uppercase text-zinc-500">{{ label }}</p>
                        <p class="text-lg font-bold text-zinc-100">{{ value ?? 0 }}</p>
                    </div>
                    <div v-if="leadership" class="rounded border border-zinc-800 bg-zinc-900 p-3 text-center">
                        <p class="text-[10px] font-black uppercase text-zinc-500">Comando</p>
                        <p class="text-lg font-bold text-zinc-100">{{ character?.Leadership ?? 0 }}</p>
                    </div>
                </div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Estatísticas Gerais</h2>
                <div class="divide-y divide-zinc-800 overflow-hidden rounded border border-zinc-900 bg-zinc-900/30">
                    <div v-for="line in lines" :key="line.label" class="flex items-center justify-between p-3">
                        <span class="text-sm font-medium">{{ line.label }}</span>
                        <span :class="`rounded bg-zinc-800 px-3 py-1 text-xs font-bold ${line.tone}`">{{ line.value ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <Link v-for="link in links" :key="link[2]" :href="route(link[1], { name })" :class="button">{{ link[2] }}</Link>
        </div>
    </Page>
</template>
