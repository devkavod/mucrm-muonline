<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Page from '../../components/Page.vue'
import { money, portrait } from '../../lib/list'

const props = defineProps(['character', 'classes', 'maps', 'columns', 'actions'])

const name = computed(() => props.character?.Name)

const leadership = computed(() => [64, 65].includes(Number(props.character?.Class ?? props.character?.class)))

const links = computed(() => [
    [props.actions?.avatar, 'user.character.profile.avatar', 'Trocar avatar'],
    [props.actions?.nickname, 'user.character.profile.nickname', 'Alterar nickname'],
    [props.actions?.classe, 'user.character.profile.classe', 'Alterar classe'],
    [props.actions?.move, 'user.character.profile.move', 'Mover personagem'],
].filter(([enabled]) => enabled))

const stats = computed(() => [
    ['Força', props.character?.Strength],
    ['Agilidade', props.character?.Dexterity],
    ['Vitalidade', props.character?.Vitality],
    ['Energia', props.character?.Energy],
    leadership.value ? ['Comando', props.character?.Leadership] : null,
].filter(Boolean))

const lines = computed(() => {
    const character = props.character
    const columns = props.columns

    return [
        { label: 'Resets', value: columns?.resets ? character?.[columns.resets] : null },
        { label: 'Master resets', value: columns?.mresets ? character?.[columns.mresets] : null },
        { label: 'PK', value: columns?.pk ? character?.[columns.pk] : null },
        { label: 'Herói', value: columns?.hero ? character?.[columns.hero] : null },
    ].filter((line) => line.value !== null && line.value !== undefined)
})

const map = computed(() => props.maps?.[props.character?.MapNumber]?.name)
</script>

<template>
    <Page :title="name" :description="classes?.[character?.Class]?.name" :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <div class="grid gap-6 lg:grid-cols-[260px_1fr]">
            <div class="space-y-4">
                <div class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-black/30 p-5 text-center">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(255,120,28,0.18),transparent_60%)]" />
                    <img :src="portrait(character?.Avatar)" alt="" class="relative mx-auto h-36 w-36 rounded-2xl border-2 border-blue-500/40 object-cover" />
                    <p class="relative mt-4 font-display text-xl font-extrabold text-white">{{ name }}</p>
                    <span class="chip-gold relative mt-2">{{ classes?.[character?.Class]?.name }}</span>
                </div>
                <div v-if="map" class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-3">
                    <p class="text-xs text-zinc-500">Localização</p>
                    <p class="mt-0.5 font-semibold text-zinc-100">{{ map }} <span class="text-xs font-normal text-zinc-500">{{ character?.MapPosX }} × {{ character?.MapPosY }}</span></p>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <p class="label mb-3">Atributos</p>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-5">
                        <div v-for="[label, value] in stats" :key="label" class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-3">
                            <p class="text-xs text-zinc-500">{{ label }}</p>
                            <p class="mt-0.5 font-display text-xl font-extrabold text-white">{{ money(value) }}</p>
                        </div>
                    </div>
                </div>

                <div v-if="lines.length">
                    <p class="label mb-3">Estatísticas</p>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        <div v-for="line in lines" :key="line.label" class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-3">
                            <p class="text-xs text-zinc-500">{{ line.label }}</p>
                            <p class="mt-0.5 font-display text-xl font-extrabold text-blue-400">{{ money(line.value) }}</p>
                        </div>
                    </div>
                </div>

                <div v-if="links.length">
                    <p class="label mb-3">Ações</p>
                    <div class="flex flex-wrap gap-2.5">
                        <Link v-for="link in links" :key="link[2]" :href="route(link[1], { name })" class="btn-ghost btn-sm">{{ link[2] }}</Link>
                    </div>
                </div>
            </div>
        </div>
    </Page>
</template>
