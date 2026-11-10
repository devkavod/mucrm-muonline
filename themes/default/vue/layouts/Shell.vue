<script setup>
import { computed } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { src, theme_src } from '@mucrm/asset'
import Flash from '../components/Flash.vue'
import ShellCard from '../components/ShellCard.vue'
import ShellRow from '../components/ShellRow.vue'
import { loginSchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'
import { useEventClock } from './events'

const navIdle = 'flex items-center rounded-md border border-transparent p-2 text-xs font-semibold uppercase tracking-wider text-zinc-400 transition-colors hover:bg-zinc-900 hover:text-white'
const navOn = 'flex items-center rounded-md border border-blue-500/30 bg-blue-950/40 p-2 text-xs font-semibold uppercase tracking-wider text-blue-400'

const page = usePage()

const app = computed(() => page.props.app)
const shell = computed(() => page.props.shell)
const account = computed(() => shell.value?.account)

const banner = computed(() => theme_src('images/banner.jpg'))
const logo = computed(() => src('images/logo.png'))
const name = computed(() => shell.value?.server?.name || app.value?.name || 'MUCRM')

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

const menu = computed(() => {
    return (shell.value?.menu || []).map((item) => {
        const href = route(item.route)

        return { ...item, href, on: pathname(href) === current.value }
    })
})

const online = computed(() => shell.value?.online || [])
const staff = computed(() => shell.value?.staff || [])

function width(row) {
    return `${Math.min(100, Number(row.total) || 0)}%`
}

function offline(member) {
    return String(member.status).toLowerCase() === 'offline'
}

function status(member) {
    return member.status ? member.status.charAt(0).toUpperCase() + member.status.slice(1) : ''
}

const form = useForm({ username: '', upassword: '' })

const usernameError = computed(() => form.errors.username || page.props.errors?.username)
const passwordError = computed(() => form.errors.upassword || page.props.errors?.upassword)

function submit() {
    if (rejectInvalid(form, loginSchema)) {
        return
    }

    form.post(route('user.auth'))
}

const links = computed(() => (account.value?.links || []).map((item) => ({
    ...item,
    href: route(item.route),
    leave: item.route === 'user.logout',
})))

const { dailyList, weeklyList } = useEventClock(
    () => shell.value?.events?.daily,
    () => shell.value?.events?.weekly,
)
</script>

<template>
    <div class="min-h-screen bg-[#1A1A1E] font-sans text-zinc-300 antialiased">
        <Flash />

        <header
            class="pointer-events-none relative mx-auto flex h-[300px] max-w-[1100px] items-center justify-end bg-cover bg-center px-8"
            :style="{ backgroundImage: banner ? `url('${banner}')` : undefined, backgroundSize: '100% auto' }"
        >
            <img v-if="logo" :src="logo" :alt="name" :title="name" class="pointer-events-auto h-48 drop-shadow-[0_20px_50px_rgba(0,0,0,1)]" />
        </header>

        <main class="relative mx-auto mb-20 max-w-[1100px]">
            <nav class="mb-3 w-full select-none border border-zinc-900 bg-zinc-950 p-1 font-sans">
                <ul class="flex flex-wrap items-center gap-1">
                    <li v-for="item in menu" :key="item.route">
                        <Link :href="item.href" :class="item.on ? navOn : navIdle">{{ item.label }}</Link>
                    </li>
                </ul>
            </nav>

            <div class="relative flex flex-col items-start justify-between gap-1 lg:flex-row">
                <aside class="flex w-full shrink-0 select-none flex-col gap-2 font-sans lg:w-[260px]">
                    <ShellCard title="Servidor">
                        <div class="space-y-1.5 p-2">
                            <ShellRow label="Nome:" :value="shell?.server?.name" />
                            <ShellRow label="Versão:" :value="shell?.server?.version" />
                            <ShellRow label="Experiência:" :value="shell?.server?.experience" />
                            <ShellRow label="Drop:" :value="shell?.server?.drop" />
                            <ShellRow label="Máx. Level:" :value="shell?.server?.max_level" />
                            <ShellRow label="Máx. Pontos:" :value="shell?.server?.max_points" />
                            <ShellRow label="Tipo de Reset:" :value="shell?.server?.type_reset" />

                            <div class="space-y-1.5 px-1 pt-4">
                                <span class="block px-1 text-xs font-semibold uppercase tracking-wider text-zinc-400">Status Online</span>
                                <div v-for="row in online" :key="row.name" class="space-y-1 px-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-zinc-300">{{ row.name }}</span>
                                        <span class="font-semibold text-white">{{ row.total }}</span>
                                    </div>
                                    <div class="h-1.5 overflow-hidden rounded-full bg-zinc-900">
                                        <div class="h-full rounded-full bg-blue-600" :style="{ width: width(row) }" />
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <Link :href="route('players.online')" class="text-xs text-blue-400">Ver todos</Link>
                                </div>
                            </div>
                        </div>
                    </ShellCard>

                    <ShellCard title="Equipe">
                        <div class="p-2">
                            <div v-if="staff.length" class="space-y-1.5">
                                <ShellRow
                                    v-for="member in staff"
                                    :key="member.name"
                                    :label="`${member.name}:`"
                                    :value="status(member)"
                                    :value-class="offline(member) ? 'font-medium text-red-500' : 'font-medium text-emerald-400'"
                                />
                            </div>
                            <div v-else class="rounded bg-zinc-900/50 p-2 text-center">
                                <p class="text-xs font-medium text-zinc-400">Nenhum membro ativo</p>
                            </div>
                        </div>
                    </ShellCard>
                </aside>

                <div class="w-full flex-1 space-y-6">
                    <slot />
                </div>

                <div class="flex w-full shrink-0 select-none flex-col gap-2 rounded bg-zinc-900/90 p-0.5 font-sans lg:w-[260px]">
                    <ShellCard title="Painel de Controle">
                        <div v-if="account" class="space-y-1.5 p-1">
                            <ShellRow label="Nome:" :value="account.name" />
                            <ShellRow label="Plano:" :value="account.plan" value-class="text-xs font-semibold uppercase text-blue-400" />
                            <ShellRow label="Expira em:" :value="account.expires" />
                            <div v-if="account.coins?.length" class="space-y-1.5 border-t border-zinc-900 pt-1.5">
                                <ShellRow v-for="coin in account.coins" :key="coin.name" :label="`${coin.name}:`" :value="coin.value" />
                            </div>
                            <nav class="space-y-0.5 pt-1">
                                <Link
                                    v-for="item in links"
                                    :key="item.route"
                                    :href="item.href"
                                    :class="item.leave
                                        ? 'flex items-center justify-between rounded px-2 py-1.5 text-zinc-500 transition-colors hover:bg-red-950/20 hover:text-red-400'
                                        : 'flex items-center justify-between rounded px-2 py-1.5 text-zinc-400 transition-colors hover:bg-zinc-900 hover:text-white'"
                                >
                                    <span class="text-xs font-semibold uppercase tracking-wider">{{ item.label }}</span>
                                    <span class="text-xs font-semibold text-zinc-600">›</span>
                                </Link>
                            </nav>
                        </div>

                        <form v-else class="space-y-3 p-3" @submit.prevent="submit">
                            <label class="block space-y-1">
                                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Login</span>
                                <input
                                    v-model="form.username"
                                    name="username"
                                    autocomplete="username"
                                    placeholder="Digite seu login"
                                    class="w-full rounded border border-zinc-800 bg-zinc-900/90 px-3 py-2 text-xs text-white outline-none placeholder:text-zinc-600 focus:border-blue-500/70"
                                />
                                <span v-if="usernameError" class="block text-[11px] text-rose-400">{{ usernameError }}</span>
                            </label>

                            <label class="block space-y-1">
                                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Senha</span>
                                <input
                                    v-model="form.upassword"
                                    name="upassword"
                                    type="password"
                                    autocomplete="current-password"
                                    placeholder="••••••••"
                                    class="w-full rounded border border-zinc-800 bg-zinc-900/90 px-3 py-2 text-xs text-white outline-none placeholder:text-zinc-600 focus:border-blue-500/70"
                                />
                                <span v-if="passwordError" class="block text-[11px] text-rose-400">{{ passwordError }}</span>
                            </label>

                            <div class="flex items-center justify-between border-t border-zinc-900 pt-2">
                                <button type="submit" :disabled="form.processing">Entrar</button>
                                <div class="flex flex-col gap-0.5 text-right">
                                    <Link :href="route('register')" class="text-[10px] font-semibold uppercase tracking-wider text-zinc-400 hover:text-blue-400">Cadastrar</Link>
                                    <Link :href="route('recover.password')" class="text-[10px] font-semibold uppercase tracking-wider text-zinc-400 hover:text-blue-400">Esqueci senha</Link>
                                </div>
                            </div>
                        </form>
                    </ShellCard>

                    <div class="flex flex-col gap-2">
                        <ShellCard title="Eventos Diários">
                            <div class="space-y-1.5 p-2">
                                <div
                                    v-for="event in dailyList"
                                    :key="event.name"
                                    :class="['flex items-center justify-between rounded bg-zinc-900/60 p-2 text-xs', event.diff <= 60 ? 'text-white' : 'text-zinc-300']"
                                >
                                    <div class="flex flex-col">
                                        <span class="text-xs font-medium uppercase tracking-wide">{{ event.name }}</span>
                                    </div>
                                    <span :class="['text-xs font-semibold', event.diff <= 60 ? 'text-blue-400' : 'text-white']">{{ event.countdown }}</span>
                                </div>
                            </div>
                        </ShellCard>
                        <ShellCard title="Eventos Semanais">
                            <div class="space-y-1.5 p-2">
                                <div
                                    v-for="event in weeklyList"
                                    :key="event.name"
                                    :class="['flex items-center justify-between rounded bg-zinc-900/60 p-2 text-xs', event.diff <= 60 ? 'text-white' : 'text-zinc-300']"
                                >
                                    <div class="flex flex-col">
                                        <span class="text-xs font-medium uppercase tracking-wide">{{ event.name }}</span>
                                        <span v-if="event.dayName" :class="['text-xs', event.diff <= 60 ? 'text-blue-300' : 'text-zinc-400']">{{ event.dayName }}</span>
                                    </div>
                                    <span :class="['text-xs font-semibold', event.diff <= 60 ? 'text-blue-400' : 'text-white']">{{ event.countdown }}</span>
                                </div>
                            </div>
                        </ShellCard>
                    </div>
                </div>
            </div>
        </main>

        <footer class="border-t border-zinc-800 bg-zinc-950/90 py-10 backdrop-blur-md">
            <div class="mx-auto flex max-w-[1070px] flex-col items-center justify-between gap-4 px-4 md:flex-row">
                <div class="text-center md:text-left">
                    <p class="text-lg font-bold uppercase tracking-tight text-zinc-100">{{ name }}</p>
                    <p class="mt-1 text-xs text-zinc-500">© Copyright {{ shell?.year }} | Todos os direitos reservados.</p>
                </div>
                <div class="flex flex-col items-center md:items-end">
                    <span class="rounded bg-zinc-800 px-2 py-1 font-mono text-[10px] tracking-tighter text-zinc-400">ENGINE: MUCRM WEB 5.0</span>
                    <a href="https://mucrm.com.br" target="_blank" class="mt-2 text-[10px] uppercase tracking-widest text-blue-400 underline hover:text-blue-200">Powered by MUCRM Game Framework</a>
                </div>
            </div>
        </footer>
    </div>
</template>
