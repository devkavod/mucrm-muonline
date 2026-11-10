<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import SectionTitle from '../SectionTitle.vue'
import { money } from '../../lib/list'

const props = defineProps({
    top: { type: Array, default: () => [] },
    classes: { type: [Object, Array], default: () => ({}) },
    images: { type: Object, default: () => ({}) },
})

/**
 * Mesma ordem do backend (home_handler::get_top_class): SM, BK, ELF, MG, DL.
 * base = código da classe inicial, para mostrar o nome mesmo sem líder.
 */
const bases = [0, 16, 32, 48, 64]

const cards = computed(() => props.top.map((leader, index) => ({
    leader,
    art: props.images?.arts?.[index] || '',
    family: props.classes?.[bases[index]]?.name || '',
    label: leader ? props.classes?.[leader.Class]?.name || '' : '',
})))
</script>

<template>
    <section id="campeoes" class="scroll-mt-32 px-4 py-14 sm:px-6">
        <div class="mx-auto max-w-[1400px]">
            <SectionTitle title="Campeões de cada" gold="classe" subtitle="O personagem com mais resets em cada uma das classes do servidor." />

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <article
                    v-for="(card, index) in cards"
                    :key="index"
                    class="group relative flex min-h-[320px] flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-panel transition-colors hover:border-blue-500/50"
                >
                    <div
                        v-if="card.art"
                        class="absolute inset-0 bg-cover bg-no-repeat transition-transform duration-700 [background-position:18%_center] group-hover:scale-105"
                        :style="{ backgroundImage: `url('${card.art}')` }"
                    />
                    <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(17,14,10,0.7)_0%,rgba(17,14,10,0)_30%,rgba(17,14,10,0.85)_68%,var(--color-panel)_100%)]" />

                    <p class="relative px-5 pt-5 font-display text-xs font-extrabold uppercase text-white drop-shadow">{{ card.family || `Classe ${index + 1}` }}</p>

                    <div class="relative mt-auto p-5">
                        <template v-if="card.leader">
                            <p v-if="card.label" class="eyebrow">{{ card.label }}</p>
                            <Link :href="route('profile.show', { type: 'char', name: card.leader.Name })" class="mt-1 block truncate font-display text-xl font-extrabold text-white hover:text-blue-300">
                                {{ card.leader.Name }}
                            </Link>
                            <p class="mt-2 inline-flex items-baseline gap-1.5 rounded-full border border-blue-500/30 bg-black/50 px-3 py-1">
                                <span class="font-display text-sm font-extrabold text-blue-400">{{ money(card.leader.resets) }}</span>
                                <span class="text-[11px] text-zinc-300">resets</span>
                            </p>
                        </template>
                        <template v-else>
                            <p class="font-display text-xl font-extrabold text-zinc-400">Sem campeão</p>
                            <p class="mt-1 text-xs text-zinc-500">O topo desta classe está livre.</p>
                        </template>
                    </div>
                </article>
            </div>
        </div>
    </section>
</template>
