<script setup>
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import Flash from '../components/Flash.vue'
import TopBar from '../components/shell/TopBar.vue'
import SiteHeader from '../components/shell/SiteHeader.vue'
import SiteFooter from '../components/shell/SiteFooter.vue'
import LoginModal from '../components/shell/LoginModal.vue'
import { rows } from '../lib/list'

const page = usePage()

const app = computed(() => page.props.app)
const shell = computed(() => page.props.shell || {})

const logo = computed(() => src('images/logo.png'))
const name = computed(() => shell.value.server?.name || app.value?.name || 'MUCRM')

function pathname(value) {
    if (typeof value !== 'string' || value === '') {
        return ''
    }

    try {
        const path = value.startsWith('http') ? new URL(value).pathname : value.split('?')[0]

        return path.length > 1 ? path.replace(/\/$/, '') : path || '/'
    } catch {
        return ''
    }
}

const current = computed(() => pathname(page.url))

const menu = computed(() => (shell.value.menu || []).map((item) => {
    const href = route(item.route)

    return { ...item, href, on: pathname(href) === current.value }
}))

/** Âncoras da segunda linha do cabeçalho: só na home e só das seções com dados. */
const sections = computed(() => {
    if (page.component !== 'Home') {
        return []
    }

    const props = page.props

    const events = shell.value.events || {}

    return [
        { id: 'inicio', label: 'Início', when: true },
        { id: 'eventos', label: 'Eventos', when: rows(events.daily).length || rows(events.weekly).length },
        { id: 'noticias', label: 'Notícias', when: true },
        { id: 'informacoes', label: 'Servidor', when: true },
        { id: 'rankings', label: 'Rankings', when: props.show_rankings || props.show_events },
        { id: 'castle-siege', label: 'Castle Siege', when: props.show_castle },
        { id: 'campeoes', label: 'Campeões', when: props.show_top_class && rows(props.top_class).length },
        { id: 'mercado', label: 'Mercado', when: rows(props.market_items).length },
    ].filter((section) => section.when)
})
</script>

<template>
    <div class="flex min-h-screen flex-col bg-page font-sans text-zinc-300 antialiased">
        <Flash />

        <TopBar :logged="Boolean(shell.account)" />
        <SiteHeader :menu="menu" :sections="sections" :account="shell.account" :logo="logo" :name="name" />
        <LoginModal v-if="!shell.account" />

        <main class="flex-1">
            <slot />
        </main>

        <SiteFooter :menu="menu" :account="shell.account" :logo="logo" :name="name" :year="shell.year" />
    </div>
</template>
