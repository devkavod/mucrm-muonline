<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import { Link } from '@inertiajs/vue3'
import Mark from '../components/Mark.vue'
import Section from '../components/Section.vue'

const props = defineProps(['boards', 'style', 'active'])

const list = computed(() => (Array.isArray(props.boards) ? props.boards : []))
const table = computed(() => props.style === 'table')

const selected = ref(list.value.findIndex((board) => board.slug === props.active))

watch(
    () => props.active,
    () => {
        selected.value = list.value.findIndex((board) => board.slug === props.active)
    },
)

function onPop() {
    const match = window.location.pathname.match(/\/ranking\/([^/]+)\/?$/)
    const slug = match ? decodeURIComponent(match[1]) : ''

    selected.value = list.value.findIndex((board) => board.slug === slug)
}

onMounted(() => window.addEventListener('popstate', onPop))
onUnmounted(() => window.removeEventListener('popstate', onPop))

function choose(index) {
    const board = list.value[index]

    selected.value = index

    if (board?.slug) {
        window.history.pushState({}, '', route('rankings.show', { slug: board.slug }))
    }
}

const board = computed(() => (selected.value >= 0 ? list.value[selected.value] : null))
const ranks = computed(() => board.value?.rankings || [])

function key(rank) {
    return `${rank.type}-${rank.count}-${rank.name || rank.guild}`
}

function profile(rank) {
    return route('profile.show', {
        type: rank.type === 'char' ? 'char' : 'guild',
        name: rank.type === 'char' ? rank.name : rank.guild,
    })
}
</script>

<template>
    <Section :title="board?.title || 'Rankings'">
        <div class="space-y-4 p-4">
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                <button
                    v-for="(item, index) in list"
                    :key="`${item.slug}-${index}`"
                    type="button"
                    :class="`rounded border p-2 text-center text-xs font-medium ${selected === index ? 'border-blue-500/30 bg-blue-950/40 text-blue-400' : 'border-zinc-700 text-zinc-400 hover:border-blue-500/10 hover:bg-blue-950/30 hover:text-white'}`"
                    @click="choose(index)"
                >
                    {{ item.title }}
                </button>
            </div>

            <p v-if="!board" class="flex items-center gap-3 bg-amber-600/5 p-6 text-sm text-amber-400">Selecione o ranking que deseja visualizar</p>

            <p v-else-if="ranks.length === 0" class="rounded border border-dashed border-zinc-800 py-16 text-center text-sm text-zinc-600">Nenhum ranking foi encontrado no momento.</p>

            <div v-else-if="table" class="space-y-2">
                <article v-for="rank in ranks" :key="key(rank)" class="flex items-center justify-between gap-4 border border-zinc-800 bg-zinc-900 p-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="rounded border border-zinc-800 bg-zinc-900/90 px-2 py-0.5 text-xs font-semibold text-zinc-400">#{{ rank.count }}</span>
                        <img v-if="rank.type === 'char'" :src="rank.avatar" alt="" class="h-8 w-8 object-contain" />
                        <Mark v-else :svg="rank.mark" class-name="h-8 w-8" />
                        <Link :href="profile(rank)" class="truncate text-sm font-semibold text-zinc-100">
                            {{ rank.type === 'char' ? rank.name : rank.guild }}
                        </Link>
                        <Link v-if="rank.type === 'char' && rank.guild" :href="route('profile.show', { type: 'guild', name: rank.guild })" class="flex items-center gap-1 border-l border-zinc-700 pl-2 text-xs text-zinc-300">
                            <Mark :svg="rank.mark" class-name="h-4 w-4" />
                            {{ rank.guild }}
                        </Link>
                        <Link v-if="rank.type === 'guild'" :href="route('profile.show', { type: 'char', name: rank.master })" class="flex items-center gap-1 border-l border-zinc-700 pl-2 text-xs text-zinc-300">
                            <img :src="rank.avatar" alt="" class="h-5 w-5 object-contain" />
                            {{ rank.master }}
                        </Link>
                    </div>
                    <div class="flex items-center gap-2 rounded border border-zinc-800 bg-zinc-950 px-3 py-1">
                        <span class="text-xs font-bold text-zinc-100">{{ rank.score }}</span>
                        <span class="text-[9px] font-black uppercase tracking-tighter text-zinc-500">{{ board.tag }}</span>
                    </div>
                </article>
            </div>

            <div v-else class="grid grid-cols-1 gap-2 font-sans sm:grid-cols-2 lg:grid-cols-4">
                <article v-for="rank in ranks" :key="key(rank)" class="flex flex-col items-center justify-between rounded border border-zinc-900 bg-zinc-950 p-3">
                    <span class="mb-3 rounded border border-zinc-800 bg-zinc-900/90 px-2 py-0.5 text-xs font-semibold text-zinc-400">#{{ rank.count }}</span>
                    <div v-if="rank.type === 'char'" class="relative mb-4">
                        <img :src="rank.avatar" alt="" class="h-16 w-16 object-contain" />
                        <Link v-if="rank.guild" :href="route('profile.show', { type: 'guild', name: rank.guild })" class="absolute -bottom-2.5 left-1/2 flex -translate-x-1/2 items-center gap-1.5 whitespace-nowrap rounded border border-zinc-800 bg-zinc-900 px-2 py-0.5 text-xs text-zinc-300">
                            <Mark :svg="rank.mark" class-name="h-3.5 w-3.5" />
                            <span>{{ rank.guild }}</span>
                        </Link>
                    </div>
                    <div v-else class="mb-4 flex flex-col items-center gap-1.5">
                        <Mark :svg="rank.mark" class-name="h-16 w-16" />
                        <Link :href="route('profile.show', { type: 'char', name: rank.master })" class="flex items-center gap-1.5 rounded border border-zinc-800 bg-zinc-900 px-2 py-0.5 text-xs text-zinc-300">
                            <img :src="rank.avatar" alt="" class="h-3.5 w-3.5 object-contain" />
                            <span>{{ rank.master }}</span>
                        </Link>
                    </div>
                    <div class="w-full space-y-2 text-center">
                        <h3 class="truncate text-xs font-semibold text-white">
                            <Link :href="profile(rank)" class="hover:text-blue-400">
                                {{ rank.type === 'char' ? rank.name : rank.guild }}
                            </Link>
                        </h3>
                        <div class="flex items-center justify-center gap-1.5 rounded border border-zinc-800 bg-zinc-900/90 px-2.5 py-1">
                            <span class="text-xs font-semibold text-white">{{ rank.score }}</span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-blue-400">{{ board.tag }}</span>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </Section>
</template>
