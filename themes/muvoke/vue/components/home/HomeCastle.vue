<script setup>
import { Link } from '@inertiajs/vue3'
import { CalendarClock, Crown, Shield, Swords } from 'lucide-vue-next'
import Mark from '../Mark.vue'
import { portrait } from '../../lib/list'

defineProps({
    castle: { type: Object, default: null },
    next: { type: String, default: '' },
    background: { type: String, default: '' },
})
</script>

<template>
    <section id="castle-siege" class="scroll-mt-32 px-4 py-8 sm:px-6">
        <div class="relative mx-auto max-w-[1400px] overflow-hidden rounded-2xl border border-blue-500/30 bg-panel shadow-[0_0_60px_-20px_rgba(245,158,11,0.35)]">
            <div v-if="background" class="absolute inset-0 bg-cover bg-center opacity-50" :style="{ backgroundImage: `url('${background}')` }" />
            <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,9,7,0.96)_0%,rgba(11,9,7,0.82)_50%,rgba(11,9,7,0.45)_100%)]" />
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_18%_50%,rgba(245,158,11,0.18),transparent_45%)]" />

            <div class="relative grid items-center gap-8 p-8 sm:p-12 lg:grid-cols-[auto_1fr_auto] lg:gap-12">
                <div class="mx-auto flex h-44 w-44 shrink-0 items-center justify-center rounded-3xl border border-blue-400/40 bg-black/50 shadow-[0_0_40px_-6px_rgba(245,158,11,0.5)] lg:mx-0">
                    <Mark v-if="castle?.mark" :svg="castle.mark" class-name="h-32 w-32" />
                    <Crown v-else :size="72" :stroke-width="1.2" class="text-blue-400/60" />
                </div>

                <div class="text-center lg:text-left">
                    <p class="eyebrow flex items-center justify-center gap-2 lg:justify-start">
                        <Shield :size="15" />
                        Castle Siege · {{ castle ? 'Dono do castelo' : 'Trono vago' }}
                    </p>

                    <template v-if="castle">
                        <h2 class="display text-gold mt-3 break-words text-5xl sm:text-6xl">{{ castle.OWNER_GUILD }}</h2>
                        <p class="mt-4 flex items-center justify-center gap-2.5 text-sm text-zinc-300 lg:justify-start">
                            <img :src="portrait(castle.avatar)" alt="" class="h-8 w-8 rounded-lg border border-zinc-700 object-cover" />
                            Guild Master
                            <Link :href="route('profile.show', { type: 'char', name: castle.G_Master })" class="font-display font-extrabold text-white hover:text-blue-300">
                                {{ castle.G_Master }}
                            </Link>
                        </p>
                        <div class="mt-7 flex flex-wrap justify-center gap-3 lg:justify-start">
                            <Link :href="route('profile.show', { type: 'guild', name: castle.OWNER_GUILD })" class="btn-primary btn-sm">Ver guild</Link>
                            <Link :href="route('profile.show', { type: 'char', name: castle.G_Master })" class="btn-ghost btn-sm">Ver Guild Master</Link>
                        </div>
                    </template>

                    <template v-else>
                        <h2 class="display mt-3 text-5xl sm:text-6xl">O trono está <span class="text-gold">vago</span></h2>
                        <p class="mt-4 max-w-lg text-sm text-zinc-300">Nenhuma guild domina o castelo neste momento. Reúna sua guild e conquiste o trono na próxima batalha.</p>
                    </template>
                </div>

                <div v-if="next" class="mx-auto w-full max-w-xs rounded-2xl border border-zinc-800 bg-black/55 p-6 text-center backdrop-blur-sm lg:mx-0 lg:w-64">
                    <CalendarClock :size="28" class="mx-auto text-blue-400" />
                    <p class="mt-3 font-display text-[11px] font-extrabold uppercase tracking-[0.12em] text-zinc-400">Próxima batalha</p>
                    <p class="mt-1.5 font-display text-2xl font-extrabold text-white">{{ next }}</p>
                    <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-zinc-500">
                        <Swords :size="13" />
                        Prepare sua guild
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
