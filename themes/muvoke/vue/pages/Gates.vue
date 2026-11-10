<script>
// Sem layout do site: a página de links usa a própria moldura (equivale a `Gates.layout = (page) => page`).
export default { layout: null }
</script>

<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'

const props = defineProps(['gates'])

const page = usePage()
const app = computed(() => page.props.app)
const name = computed(() => page.props.shell?.server?.name || app.value?.name || '')
const list = computed(() => (Array.isArray(props.gates) ? props.gates : []))
</script>

<template>
    <div class="flex min-h-screen items-start justify-center bg-page text-zinc-300">
        <div class="relative flex min-h-screen w-full max-w-[460px] flex-col overflow-hidden border-x border-zinc-800 bg-panel pb-10">
            <div class="relative aspect-[16/9] overflow-hidden">
                <img :src="src('images/gate-wallpaper.png')" alt="" class="h-full w-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-panel via-panel/30 to-transparent" />
            </div>

            <div class="relative z-10 -mt-14 flex flex-col items-center px-6 text-center">
                <img :src="src('images/logo.png')" alt="" class="h-24 w-auto drop-shadow-[0_10px_30px_rgba(255,110,20,0.35)]" />
                <h1 class="display mt-4 text-2xl">{{ name }}</h1>
                <p class="mt-2 text-sm text-zinc-400">Links oficiais e canais de atendimento</p>
            </div>

            <div class="mt-8 flex-1 space-y-3 px-6">
                <a
                    v-for="item in list"
                    :key="item.link || item.title"
                    :href="item.link"
                    target="_blank"
                    rel="noreferrer"
                    class="group flex items-center gap-4 rounded-2xl border border-zinc-800 bg-black/30 p-4 transition-all hover:-translate-y-0.5 hover:border-blue-500/50"
                >
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-zinc-800 bg-zinc-100">
                        <img v-if="item.icon" :src="src(`images/redes/${item.icon}.svg`)" alt="" class="h-5 w-5 object-contain" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-display text-sm font-extrabold uppercase text-white group-hover:text-blue-300">{{ item.title }}</span>
                        <span v-if="item.description" class="block truncate text-xs text-zinc-500">{{ item.description }}</span>
                    </span>
                    <span class="font-display text-sm font-bold text-zinc-600 transition-colors group-hover:text-blue-400">›</span>
                </a>
                <p v-if="!list.length" class="empty">Nenhum link cadastrado.</p>
            </div>

            <footer class="mt-10 border-t border-zinc-800 pt-5 text-center">
                <a href="https://mucrm.com.br" target="_blank" rel="noreferrer" class="text-[10px] uppercase tracking-[0.25em] text-zinc-600 hover:text-blue-400">Powered by MUCRM Game Framework</a>
            </footer>
        </div>
    </div>
</template>
