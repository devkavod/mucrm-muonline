<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { money } from '../../lib/list'

const props = defineProps({
    server: { type: Object, default: () => ({}) },
    online: { type: Array, default: () => [] },
    name: { type: String, default: '' },
    banner: { type: String, default: '' },
    logged: { type: Boolean, default: false },
})

const total = computed(() => props.online.reduce((sum, row) => sum + (Number(row.total) || 0), 0))
const headline = computed(() => props.server?.experience || props.name)

const subtitle = computed(() => {
    const reset = String(props.server?.type_reset || '').trim()

    return reset ? `Reset ${reset}` : ''
})

const chips = computed(() => [
    props.server?.max_level && `Level máx. ${props.server.max_level}`,
    props.server?.max_points && `${props.server.max_points} pontos`,
    props.server?.drop && `Drop ${props.server.drop}`,
].filter(Boolean))
</script>

<template>
    <section id="inicio" class="relative scroll-mt-32 overflow-hidden border-b border-zinc-800/60">
        <div v-if="banner" class="absolute inset-0 bg-cover bg-center" :style="{ backgroundImage: `url('${banner}')` }" />
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(11,9,7,0.45)_0%,rgba(11,9,7,0.85)_70%)]" />
        <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-page to-transparent" />

        <div class="relative mx-auto flex min-h-[500px] max-w-[1400px] flex-col items-center justify-center px-4 py-14 text-center sm:px-6">
            <p class="display text-4xl drop-shadow-[0_4px_16px_rgba(0,0,0,0.8)] sm:text-5xl">
                {{ name }}<sup v-if="server?.version" class="ml-1 align-super text-base font-extrabold normal-case sm:text-lg">{{ server.version }}</sup>
            </p>
            <h1 class="display text-gold mt-1 text-6xl drop-shadow-[0_6px_30px_rgba(255,120,28,0.35)] sm:text-8xl">{{ headline }}</h1>
            <p v-if="subtitle" class="mt-4 text-lg text-zinc-100 drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]">{{ subtitle }}</p>

            <div v-if="chips.length" class="mt-6 flex flex-wrap items-center justify-center rounded-xl border border-white/10 bg-black/50 py-2 backdrop-blur-sm">
                <span v-for="(chip, index) in chips" :key="chip" :class="['px-5 py-1 text-[15px] text-zinc-100', index ? 'border-l border-white/15' : '']">
                    {{ chip }}
                </span>
            </div>

            <Link :href="route('players.online')" class="mt-3 flex items-center rounded-xl border border-white/10 bg-black/50 py-2 backdrop-blur-sm transition-colors hover:border-blue-400/40">
                <span class="flex items-center gap-2.5 px-5 font-display text-sm font-extrabold uppercase tracking-[0.06em] text-white">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]" />
                    Servidor online
                </span>
                <span class="flex items-baseline gap-2 border-l border-white/15 px-5">
                    <span class="font-display text-xl font-extrabold text-blue-400">{{ money(total) }}</span>
                    <span class="font-display text-xs font-extrabold uppercase text-zinc-300">total online</span>
                </span>
            </Link>

            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <Link v-if="!logged" :href="route('register')" class="btn-primary btn-lg">Jogar grátis</Link>
                <Link v-else :href="route('user.panel')" class="btn-primary btn-lg">Minha conta</Link>
                <Link :href="route('download')" class="btn-ghost btn-lg">Baixar o jogo</Link>
                <Link :href="`${route('info')}#eventos`" class="btn-ghost btn-lg">Eventos automáticos</Link>
            </div>
        </div>
    </section>
</template>
