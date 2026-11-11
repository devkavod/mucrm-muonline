<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { Link } from '@inertiajs/vue3'
import Swiper from 'swiper'
import 'swiper/css'
import { ChevronLeft, ChevronRight } from 'lucide-vue-next'
import SectionTitle from '../SectionTitle.vue'
import RankRow from './RankRow.vue'
import { boardsOf } from './rank'

const props = defineProps({
    rankings: { type: [Array, Object], default: () => [] },
    show: { type: Boolean, default: false },
    staff: { type: Array, default: () => [] },
})

const boards = computed(() => (props.show ? boardsOf(props.rankings) : []))

const root = ref(null)
const pages = ref(0)
const current = ref(0)
let swiper = null

function sync() {
    if (!swiper) return

    pages.value = swiper.snapGrid.length
    current.value = swiper.snapIndex
}

function mount() {
    if (!root.value) return

    swiper = new Swiper(root.value, {
        slidesPerView: 1,
        slidesPerGroup: 1,
        spaceBetween: 20,
        speed: 550,
        watchOverflow: true,
        breakpoints: {
            768: { slidesPerView: 2, slidesPerGroup: 2 },
        },
        on: {
            init: sync,
            slideChange: sync,
            snapGridLengthChange: sync,
            resize: sync,
        },
    })

    sync()
}

function go(index) {
    swiper?.slideTo(index * swiper.params.slidesPerGroup)
}

function prev() {
    swiper?.slidePrev()
}

function next() {
    swiper?.slideNext()
}

watch(() => boards.value.length, async () => {
    await nextTick()

    if (swiper) {
        swiper.update()
        sync()
    } else {
        mount()
    }
})

onMounted(mount)
onBeforeUnmount(() => {
    swiper?.destroy(true, true)
    swiper = null
})

function offline(member) {
    return String(member.status).toLowerCase() === 'offline'
}
</script>

<template>
    <section v-if="boards.length || staff.length" id="rankings" class="scroll-mt-32 px-4 py-14 sm:px-6">
        <div class="mx-auto max-w-[1400px]">
            <SectionTitle title="Hall da" gold="fama" subtitle="Os jogadores e guilds que dominam o servidor neste momento.">
                <div class="mt-6 flex justify-center">
                    <Link :href="to('rankings')" class="btn-ghost btn-sm">Ranking completo</Link>
                </div>
            </SectionTitle>

            <div :class="['grid items-start gap-5', boards.length && staff.length ? 'lg:grid-cols-[minmax(0,1fr)_320px]' : '']">
                <div v-if="boards.length" class="min-w-0">
                    <div ref="root" class="swiper">
                        <div class="swiper-wrapper">
                            <div v-for="(board, index) in boards" :key="`${board.title}-${index}`" class="swiper-slide !h-auto">
                                <article class="card flex h-full flex-col overflow-hidden">
                                    <div class="card-head py-3.5">
                                        <h3 class="card-title">{{ board.title }}</h3>
                                        <span class="chip">Top {{ board.list.length }}</span>
                                    </div>

                                    <ol v-if="board.list.length" class="flex-1 divide-y divide-zinc-800/70">
                                        <RankRow v-for="(rank, position) in board.list" :key="position" :rank="rank" :position="position + 1" />
                                    </ol>
                                    <p v-else class="flex-1 px-5 py-10 text-center text-sm text-zinc-500">Sem pontuação registrada ainda.</p>
                                </article>
                            </div>
                        </div>
                    </div>

                    <div v-if="pages > 1" class="mt-5 flex items-center justify-center gap-4">
                        <button type="button" aria-label="Anterior" class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-800 bg-black/40 text-zinc-300 transition-colors hover:border-blue-500/60 hover:text-white disabled:opacity-30" :disabled="current === 0" @click="prev">
                            <ChevronLeft :size="18" />
                        </button>
                        <div class="flex items-center gap-2">
                            <button
                                v-for="page in pages"
                                :key="page"
                                type="button"
                                :aria-label="`Página ${page}`"
                                :class="['h-2 rounded-full transition-all', page - 1 === current ? 'w-7 bg-gradient-to-r from-[#ffc24a] to-[#e2481a]' : 'w-2 bg-zinc-700 hover:bg-zinc-500']"
                                @click="go(page - 1)"
                            />
                        </div>
                        <button type="button" aria-label="Próximo" class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-800 bg-black/40 text-zinc-300 transition-colors hover:border-blue-500/60 hover:text-white disabled:opacity-30" :disabled="current >= pages - 1" @click="next">
                            <ChevronRight :size="18" />
                        </button>
                    </div>
                </div>

                <aside v-if="staff.length" class="card overflow-hidden">
                    <div class="card-head py-3.5">
                        <h3 class="card-title">Equipe do jogo</h3>
                        <span class="chip-ok">{{ staff.filter((member) => !offline(member)).length }} online</span>
                    </div>
                    <ul class="divide-y divide-zinc-800/70">
                        <li v-for="member in staff" :key="member.name" class="flex items-center justify-between gap-3 px-5 py-3">
                            <Link :href="to('profile.show', { type: 'char', name: member.name })" class="truncate text-sm font-semibold text-zinc-100 hover:text-blue-300">{{ member.name }}</Link>
                            <span :class="offline(member) ? 'chip' : 'chip-ok'">
                                <span :class="['h-1.5 w-1.5 rounded-full', offline(member) ? 'bg-zinc-600' : 'bg-emerald-400']" />
                                <span class="capitalize">{{ member.status }}</span>
                            </span>
                        </li>
                    </ul>
                </aside>
            </div>
        </div>
    </section>
</template>
