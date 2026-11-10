<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { ChevronDown, Menu, X } from 'lucide-vue-next'
import AccountMenu from './AccountMenu.vue'
import { useDropdown } from '../../lib/dropdown'

const props = defineProps({
    menu: { type: Array, default: () => [] },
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
let stopNavigate = null

onMounted(() => {
    stopNavigate = router.on('navigate', () => {
        mobile.value = false
    })
})

onUnmounted(() => stopNavigate?.())

const navLink = 'relative py-2 font-display text-[13px] font-bold uppercase tracking-[0.04em] transition-colors'
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-zinc-800 bg-[#0e0c0a]/95 backdrop-blur-md">
        <div class="mx-auto flex h-[68px] max-w-[1400px] items-center gap-6 px-4 sm:px-6">
            <Link :href="route('home')" class="shrink-0">
                <img v-if="logo" :src="logo" :alt="name" :title="name" class="h-12 w-auto drop-shadow-[0_4px_12px_rgba(255,110,20,0.25)]" />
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
                    <span v-if="item.on" class="absolute inset-x-0 -bottom-[13px] h-0.5 rounded-full bg-gradient-to-r from-blue-300 via-blue-500 to-blood-500" />
                </Link>

                <div v-if="extra.length" ref="moreRoot" class="relative">
                    <button type="button" :class="[navLink, 'flex items-center gap-1.5', extraOn ? 'text-blue-400' : 'text-zinc-200 hover:text-blue-300']" @click="toggleMore">
                        Mais
                        <ChevronDown :size="14" :class="['transition-transform', moreOpen ? 'rotate-180' : '']" />
                    </button>
                    <div v-if="moreOpen" class="absolute left-0 top-full z-50 mt-5 w-64 rounded-2xl border border-zinc-800 bg-panel p-2 shadow-[0_30px_60px_-20px_rgba(0,0,0,0.95)]">
                        <Link
                            v-for="item in extra"
                            :key="item.route"
                            :href="item.href"
                            :class="['block rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors', item.on ? 'bg-blue-950/60 text-blue-300' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white']"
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
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-zinc-700 text-zinc-200 transition-colors hover:border-blue-400/60 xl:hidden"
                    :aria-expanded="mobile"
                    aria-label="Menu"
                    @click="mobile = !mobile"
                >
                    <X v-if="mobile" :size="18" />
                    <Menu v-else :size="18" />
                </button>
            </div>
        </div>

        <nav v-if="mobile" class="max-h-[70vh] overflow-y-auto border-t border-zinc-800 bg-panel px-4 py-3 xl:hidden">
            <Link
                v-for="item in menu"
                :key="item.route"
                :href="item.href"
                :class="['block rounded-xl px-3 py-2.5 font-display text-sm font-bold uppercase', item.on ? 'bg-blue-950/60 text-blue-300' : 'text-zinc-300']"
            >
                {{ item.label }}
            </Link>
            <Link :href="account ? route('download') : route('register')" class="btn-primary btn-sm mt-3 w-full sm:hidden">
                {{ account ? 'Baixar o jogo' : 'Começar a jogar' }}
            </Link>
        </nav>
    </header>
</template>
