<script setup>
import { computed, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import { ChevronDown, LogOut } from 'lucide-vue-next'
import Shell from './Shell.vue'

const page = usePage()
const account = computed(() => page.props.shell?.account)
const options = computed(() => account.value?.options || { email: true, password: true, pid: true })

function pathOf(href) {
    try {
        const path = new URL(href, window.location.origin).pathname

        return path.length > 1 ? path.replace(/\/$/, '') : path
    } catch {
        return ''
    }
}

const current = computed(() => pathOf(page.url))

/** Grupos do menu. Serviços vêm de shell.account.links (já filtrados pelo backend). */
const groups = computed(() => {
    const links = account.value?.links || []

    const conta = [
        { label: 'Painel da conta', route: 'user.panel' },
        options.value.email && { label: 'Alterar e-mail', route: 'user.email' },
        options.value.password && { label: 'Alterar senha', route: 'user.password' },
        options.value.pid && { label: 'Personal ID', route: 'user.pid' },
        { label: 'Suporte', route: 'user.tickets.index' },
    ].filter(Boolean)

    const servicos = links
        .filter((item) => item.route !== 'user.panel' && item.route !== 'user.logout')
        .map((item) => ({ label: item.label, route: item.route }))

    return [
        { title: 'Conta', items: conta },
        { title: 'Serviços', items: servicos },
    ]
        .filter((group) => group.items.length)
        .map((group) => ({
            ...group,
            items: group.items.map((item) => {
                const href = route(item.route)

                return { ...item, href, path: pathOf(href) }
            }),
        }))
})

/** Item ativo: o caminho mais longo que casa com a URL atual (ex.: /user/character/x → Painel). */
const activePath = computed(() => {
    let best = ''

    groups.value.forEach((group) => group.items.forEach((item) => {
        if (item.path && (current.value === item.path || current.value.startsWith(`${item.path}/`)) && item.path.length > best.length) {
            best = item.path
        }
    }))

    return best
})

const activeLabel = computed(() => {
    for (const group of groups.value) {
        const hit = group.items.find((item) => item.path === activePath.value)

        if (hit) {
            return hit.label
        }
    }

    return 'Menu da conta'
})

const menuOpen = ref(false)
const initial = computed(() => String(account.value?.name || '?').trim().charAt(0).toUpperCase())
</script>

<template>
    <Shell>
        <div class="relative">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-64 bg-[radial-gradient(ellipse_at_top,rgba(255,120,28,0.08),transparent_70%)]" />

            <div class="relative mx-auto grid w-full max-w-[1400px] items-start gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[290px_1fr] lg:py-12">
                <aside v-if="account" class="card overflow-hidden lg:sticky lg:top-[88px]">
                    <div class="relative overflow-hidden border-b border-zinc-800 p-5">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_0%_0%,rgba(255,120,28,0.18),transparent_60%)]" />
                        <div class="relative flex items-center gap-3.5">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-b from-[#ffc24a] via-[#ff8a1c] to-[#e2481a] font-display text-xl font-black text-[#2a0c00]">{{ initial }}</span>
                            <div class="min-w-0">
                                <p class="truncate font-display text-lg font-extrabold text-white">{{ account.name }}</p>
                                <span v-if="account.plan" class="chip-gold mt-1 uppercase">{{ account.plan }}</span>
                            </div>
                        </div>
                        <p v-if="account.expires" class="relative mt-3 text-xs text-zinc-500">Plano expira em <span class="text-zinc-300">{{ account.expires }}</span></p>

                        <dl v-if="account.coins?.length" class="relative mt-4 grid grid-cols-2 gap-2">
                            <div v-for="coin in account.coins" :key="coin.name" class="rounded-xl border border-zinc-800 bg-black/40 px-3 py-2">
                                <dt class="truncate text-[11px] text-zinc-500">{{ coin.name }}</dt>
                                <dd class="truncate font-display text-sm font-extrabold text-white">{{ coin.value }}</dd>
                            </div>
                        </dl>
                    </div>

                    <button
                        type="button"
                        class="flex w-full items-center justify-between px-5 py-3.5 text-sm font-semibold text-zinc-200 lg:hidden"
                        :aria-expanded="menuOpen"
                        @click="menuOpen = !menuOpen"
                    >
                        {{ activeLabel }}
                        <ChevronDown :size="16" :class="['transition-transform', menuOpen ? 'rotate-180' : '']" />
                    </button>

                    <nav :class="['space-y-4 p-3', menuOpen ? 'block border-t border-zinc-800' : 'hidden lg:block']">
                        <div v-for="group in groups" :key="group.title">
                            <p class="px-3 pb-1.5 font-display text-[10px] font-bold uppercase tracking-[0.14em] text-zinc-600">{{ group.title }}</p>
                            <Link
                                v-for="item in group.items"
                                :key="item.route"
                                :href="item.href"
                                :class="[
                                    'flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors',
                                    item.path === activePath ? 'bg-blue-950/70 text-blue-300 shadow-[inset_2px_0_0_var(--color-blue-400)]' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white',
                                ]"
                            >
                                {{ item.label }}
                            </Link>
                        </div>

                        <Link :href="route('user.logout')" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold text-zinc-500 transition-colors hover:bg-blood-950/60 hover:text-blood-300">
                            Sair da conta
                            <LogOut :size="15" />
                        </Link>
                    </nav>
                </aside>

                <div :class="['min-w-0 space-y-6', account ? '' : 'lg:col-span-2']">
                    <slot />
                </div>
            </div>
        </div>
    </Shell>
</template>
