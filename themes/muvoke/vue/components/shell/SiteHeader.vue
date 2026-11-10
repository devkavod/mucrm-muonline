<script setup>
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { ChevronDown, Menu, X } from 'lucide-vue-next'
import AccountMenu from './AccountMenu.vue'
import { useDropdown } from '../../lib/dropdown'

const props = defineProps({
    menu: { type: Array, default: () => [] },
    sections: { type: Array, default: () => [] },
    account: { type: Object, default: null },
    logo: { type: String, default: '' },
    name: { type: String, default: '' },
})

/** Itens que cabem na barra; o resto vai para "Mais". */
const INLINE = 6

const primary = computed(() => props.menu.slice(0, INLINE))
const extra = computed(() => props.menu.slice(INLINE))
const extraOn = computed(() => extra.value.some((item) => item.on))

const { open: moreOpen, root: moreRoot, toggle: toggleMore } = useDropdown()
const mobile = ref(false)

/* Segunda linha: âncoras das seções da página, com a seção visível destacada. */
const spot = ref('')
let observer = null
let stopNavigate = null

function observe() {
    observer?.disconnect()
    spot.value = props.sections[0]?.id || ''

    if (!props.sections.length || typeof IntersectionObserver === 'undefined') {
        return
    }

    observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                spot.value = entry.target.id
            }
        })
    }, { rootMargin: '-45% 0px -50% 0px' })

    props.sections.forEach((section) => {
        const element = document.getElementById(section.id)

        if (element) {
            observer.observe(element)
        }
    })
}

watch(() => props.sections.map((section) => section.id).join(), () => nextTick(observe))

onMounted(() => {
    nextTick(observe)
    stopNavigate = router.on('navigate', () => {
        mobile.value = false
    })
})

onUnmounted(() => {
    observer?.disconnect()
    stopNavigate?.()
})

const navLink = 'font-display text-[13px] font-bold uppercase tracking-[0.06em] transition-colors'
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-zinc-800 bg-[#0e0b08]/95 backdrop-blur-md">
        <div class="mx-auto flex h-[62px] max-w-[1400px] items-center gap-6 px-4 sm:px-6">
            <Link :href="route('home')" class="shrink-0">
                <img v-if="logo" :src="logo" :alt="name" :title="name" class="h-12 w-auto" />
                <span v-else class="display text-xl">{{ name }}</span>
            </Link>

            <nav class="ml-4 hidden flex-1 items-center gap-7 xl:flex">
                <Link
                    v-for="item in primary"
                    :key="item.route"
                    :href="item.href"
                    :class="[navLink, item.on ? 'text-blue-400' : 'text-zinc-200 hover:text-blue-300']"
                >
                    {{ item.label }}
                </Link>

                <div v-if="extra.length" ref="moreRoot" class="relative">
                    <button type="button" :class="[navLink, 'flex items-center gap-1.5', extraOn ? 'text-blue-400' : 'text-zinc-200 hover:text-blue-300']" @click="toggleMore">
                        Mais
                        <ChevronDown :size="14" :class="['transition-transform', moreOpen ? 'rotate-180' : '']" />
                    </button>
                    <div v-if="moreOpen" class="absolute left-0 top-full z-50 mt-5 w-64 rounded-2xl border border-zinc-800 bg-zinc-950 p-2 shadow-[0_30px_60px_-20px_rgba(0,0,0,0.95)]">
                        <Link
                            v-for="item in extra"
                            :key="item.route"
                            :href="item.href"
                            :class="['block rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors', item.on ? 'bg-zinc-900 text-blue-400' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white']"
                        >
                            {{ item.label }}
                        </Link>
                    </div>
                </div>
            </nav>

            <div class="ml-auto flex items-center gap-2.5 xl:ml-0">
                <AccountMenu :account="account" />

                <Link :href="account ? route('download') : route('register')" class="btn-primary btn-sm hidden sm:inline-flex">
                    {{ account ? 'Baixar o jogo' : 'Começar a jogar' }}
                </Link>

                <button
                    type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-zinc-700 text-zinc-200 xl:hidden"
                    :aria-expanded="mobile"
                    aria-label="Menu"
                    @click="mobile = !mobile"
                >
                    <X v-if="mobile" :size="18" />
                    <Menu v-else :size="18" />
                </button>
            </div>
        </div>

        <nav v-if="sections.length" class="hidden border-t border-zinc-800/80 bg-gradient-to-b from-[#1a140d] to-[#120e0a] md:block">
            <div class="mx-auto flex h-12 max-w-[1400px] items-stretch justify-between gap-2 overflow-x-auto px-4 sm:px-6">
                <a
                    v-for="section in sections"
                    :key="section.id"
                    :href="`#${section.id}`"
                    :class="[
                        'relative flex shrink-0 items-center px-4 font-display text-[13px] font-bold uppercase tracking-[0.04em] transition-colors',
                        spot === section.id ? 'text-white' : 'text-zinc-400 hover:text-zinc-100',
                    ]"
                >
                    {{ section.label }}
                    <span v-if="spot === section.id" class="absolute inset-x-2 bottom-0 h-0.5 rounded-full bg-gradient-to-r from-blue-600 via-blue-300 to-blue-600" />
                </a>
            </div>
        </nav>

        <nav v-if="mobile" class="max-h-[70vh] overflow-y-auto border-t border-zinc-800 bg-zinc-950 px-4 py-3 xl:hidden">
            <Link
                v-for="item in menu"
                :key="item.route"
                :href="item.href"
                :class="['block rounded-xl px-3 py-2.5 font-display text-sm font-bold uppercase', item.on ? 'bg-zinc-900 text-blue-400' : 'text-zinc-300']"
            >
                {{ item.label }}
            </Link>
            <Link :href="account ? route('download') : route('register')" class="btn-primary btn-sm mt-3 w-full sm:hidden">
                {{ account ? 'Baixar o jogo' : 'Começar a jogar' }}
            </Link>
        </nav>
    </header>
</template>
