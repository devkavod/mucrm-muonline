<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue'
import { Link } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import { ArrowRight, ChevronLeft, ChevronRight, Newspaper } from 'lucide-vue-next'
import { when } from '../../lib/list'

const props = defineProps({
    slides: { type: Array, default: () => [] },
    posts: { type: Array, default: () => [] },
    banner: { type: String, default: '' },
})

const active = ref(0)
let timer = null

const slide = computed(() => props.slides[active.value] || null)
const list = computed(() => props.posts.slice(0, 5))

function go(index) {
    if (props.slides.length) {
        active.value = (index + props.slides.length) % props.slides.length
    }
}

function restart() {
    window.clearInterval(timer)
    timer = window.setInterval(() => {
        if (props.slides.length > 1) {
            go(active.value + 1)
        }
    }, 6000)
}

function pick(index) {
    go(index)
    restart()
}

watch(() => props.slides.length, () => {
    active.value = 0
})

onMounted(restart)
onUnmounted(() => window.clearInterval(timer))

function color(item) {
    return `#${item?.category?.color_tag || 'f59e0b'}`
}

function image(item) {
    return item?.image ? src(`platform/posts/${item.image}`) : ''
}
</script>

<template>
    <section id="noticias" class="scroll-mt-32 px-4 py-8 sm:px-6">
        <div class="mx-auto grid max-w-[1400px] gap-5 lg:grid-cols-[1.65fr_1fr]">
            <div class="group relative min-h-[300px] overflow-hidden rounded-2xl border border-zinc-800 bg-panel lg:min-h-[440px]">
                <Transition
                    enter-active-class="transition-opacity duration-700"
                    enter-from-class="opacity-0"
                    leave-active-class="absolute inset-0 transition-opacity duration-700"
                    leave-to-class="opacity-0"
                >
                    <img
                        v-if="slide"
                        :key="slide.id || slide.image"
                        :src="src(`platform/sliders/${slide.image}`)"
                        alt=""
                        class="absolute inset-0 h-full w-full object-cover"
                    />
                    <img v-else-if="banner" :src="banner" alt="" class="absolute inset-0 h-full w-full object-cover opacity-60" />
                </Transition>
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/10 to-transparent" />

                <div v-if="slide?.description || slide?.url" class="absolute inset-x-0 bottom-0 flex flex-wrap items-end justify-between gap-4 p-6 sm:p-8">
                    <p v-if="slide.description" class="max-w-lg font-display text-xl font-extrabold leading-snug text-white sm:text-2xl">{{ slide.description }}</p>
                    <a v-if="slide.url" :href="slide.url" class="btn-primary btn-sm shrink-0">
                        Saiba mais
                        <ArrowRight :size="15" />
                    </a>
                </div>

                <template v-if="slides.length > 1">
                    <button
                        type="button"
                        aria-label="Anterior"
                        class="absolute left-4 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-black/60 text-white opacity-0 transition-opacity hover:border-blue-400/60 group-hover:opacity-100"
                        @click="pick(active - 1)"
                    >
                        <ChevronLeft :size="20" />
                    </button>
                    <button
                        type="button"
                        aria-label="Próximo"
                        class="absolute right-4 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full border border-white/15 bg-black/60 text-white opacity-0 transition-opacity hover:border-blue-400/60 group-hover:opacity-100"
                        @click="pick(active + 1)"
                    >
                        <ChevronRight :size="20" />
                    </button>
                    <div class="absolute right-6 top-5 flex gap-1.5">
                        <button
                            v-for="(item, index) in slides"
                            :key="item.id || index"
                            type="button"
                            :aria-label="`Slide ${index + 1}`"
                            :class="['h-1.5 rounded-full transition-all', index === active ? 'w-7 bg-blue-400' : 'w-1.5 bg-white/50 hover:bg-white']"
                            @click="pick(index)"
                        />
                    </div>
                </template>
            </div>

            <div class="card flex flex-col overflow-hidden">
                <h2 class="flex items-center gap-2.5 border-b border-zinc-800 bg-gradient-to-r from-blue-950/50 to-transparent px-5 py-4 font-display text-sm font-extrabold uppercase text-white">
                    <Newspaper :size="18" class="text-blue-400" />
                    Últimas notícias
                </h2>

                <ul v-if="list.length" class="flex-1 divide-y divide-zinc-800/70">
                    <li v-for="post in list" :key="post.id || post.slug">
                        <Link :href="route('posts.show', { post: post.slug })" class="group flex items-center gap-3.5 px-5 py-3 transition-colors hover:bg-zinc-900/60">
                            <img v-if="image(post)" :src="image(post)" alt="" class="h-12 w-16 shrink-0 rounded-lg object-cover" />
                            <span v-else class="flex h-12 w-16 shrink-0 items-center justify-center rounded-lg border border-zinc-800 bg-black/30">
                                <Newspaper :size="18" :style="{ color: color(post) }" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-center gap-2 text-[11px]">
                                    <span class="font-display font-extrabold uppercase" :style="{ color: color(post) }">{{ post.category?.name || 'Notícia' }}</span>
                                    <span class="text-zinc-600">{{ when(post.created_at) }}</span>
                                </span>
                                <span class="mt-0.5 block truncate text-sm font-semibold text-zinc-100 group-hover:text-blue-300">{{ post.title }}</span>
                            </span>
                        </Link>
                    </li>
                </ul>
                <p v-else class="flex-1 px-5 py-10 text-center text-sm text-zinc-500">Nenhuma notícia publicada ainda.</p>

                <div class="border-t border-zinc-800 p-4">
                    <Link :href="route('posts.all')" class="btn-ghost btn-sm w-full">
                        Ver todas as notícias
                        <ArrowRight :size="15" />
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>
