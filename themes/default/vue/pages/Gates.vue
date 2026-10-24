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
const list = computed(() => (Array.isArray(props.gates) ? props.gates : []))
</script>

<template>
    <div class="flex min-h-screen items-start justify-center bg-zinc-50 text-zinc-900">
        <div class="flex min-h-screen w-full max-w-[440px] flex-col border-x border-zinc-200/80 bg-white pb-12 shadow-[0_0_50px_-15px_rgba(0,0,0,0.08)]">
            <div class="relative aspect-[16/9] overflow-hidden border-b border-zinc-200/60 bg-zinc-100">
                <img :src="src('images/gate-wallpaper.png')" alt="" class="h-full w-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent" />
            </div>
            <div class="relative z-20 -mt-12 mb-8 flex flex-col items-center px-6 text-center">
                <div class="size-24 overflow-hidden rounded-2xl border-2 border-white bg-white p-1 shadow-[0_15px_35px_-5px_rgba(0,0,0,0.12)]">
                    <img :src="src('images/logo.png')" alt="" class="h-full w-full rounded object-cover" />
                </div>
                <h1 class="mt-4 text-2xl font-bold uppercase tracking-tighter text-zinc-950">{{ app?.name }}</h1>
                <div class="my-3 h-0.5 w-8 bg-zinc-200" />
                <p class="max-w-[85%] text-xs font-medium tracking-wide text-zinc-500">Links Oficiais e Canais de Atendimento</p>
            </div>
            <div class="flex-1 px-6">
                <div class="grid grid-cols-2 gap-3">
                    <a
                        v-for="item in list"
                        :key="item.link || item.title"
                        :href="item.link"
                        target="_blank"
                        rel="noreferrer"
                        class="flex min-h-[95px] flex-col justify-between rounded border border-zinc-200/70 bg-white p-4 shadow-sm"
                    >
                        <div class="mb-2 flex size-8 items-center justify-center rounded border border-zinc-100 bg-zinc-50">
                            <img v-if="item.icon" :src="src(`images/redes/${item.icon}.svg`)" alt="" class="size-4 object-contain" />
                        </div>
                        <div class="w-full truncate leading-tight">
                            <span class="block truncate text-xs font-semibold uppercase tracking-wide text-zinc-800">{{ item.title }}</span>
                            <span v-if="item.description" class="mt-0.5 block truncate text-[10px] text-zinc-500">{{ item.description }}</span>
                        </div>
                    </a>
                </div>
            </div>
            <footer class="mt-12 border-t border-zinc-100 pt-4 text-center">
                <a href="https://mucrm.com.br" target="_blank" rel="noreferrer" class="text-[10px] uppercase tracking-[0.25em] text-zinc-700">Powered by <span class="font-bold text-zinc-500">MUCRM Game Framework</span></a>
            </footer>
        </div>
    </div>
</template>
