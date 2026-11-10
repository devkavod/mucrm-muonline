<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { CircleHelp, Download, House, Info, Monitor, UserRound } from 'lucide-vue-next'

const props = defineProps({
    menu: { type: Array, default: () => [] },
    account: { type: Object, default: null },
    logo: { type: String, default: '' },
    name: { type: String, default: '' },
    year: { type: [String, Number], default: '' },
})

const site = computed(() => props.menu.slice(0, 6))

const conta = computed(() => {
    if (props.account) {
        return (props.account.links || []).map((item) => ({ label: item.label, href: route(item.route) }))
    }

    return [
        { label: 'Criar conta', href: route('register') },
        { label: 'Recuperar senha', href: route('recover.password') },
    ]
})

const info = computed(() => [
    { label: 'Informações do servidor', href: route('info') },
    { label: 'Rankings', href: route('rankings') },
    { label: 'Jogadores online', href: route('players.online') },
    { label: 'Notícias', href: route('posts.all') },
])

const columns = computed(() => [
    { title: 'Site', icon: House, links: site.value },
    { title: 'Conta', icon: UserRound, links: conta.value },
    { title: 'Informações', icon: Info, links: info.value },
])
</script>

<template>
    <footer class="border-t border-zinc-800 bg-[#15110c]">
        <div class="mx-auto grid max-w-[1400px] gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-[0.8fr_1fr_1fr_1fr_auto]">
            <div>
                <img v-if="logo" :src="logo" :alt="name" class="h-16 w-auto" />
                <p v-else class="display text-2xl">{{ name }}</p>
            </div>

            <div v-for="column in columns" :key="column.title">
                <p class="flex items-center gap-2 font-display text-sm font-extrabold uppercase text-white">
                    <component :is="column.icon" :size="16" class="text-blue-400" />
                    {{ column.title }}
                </p>
                <ul class="mt-4 space-y-2 pl-6 text-sm">
                    <li v-for="link in column.links" :key="link.href">
                        <Link :href="link.href" class="text-zinc-300 transition-colors hover:text-blue-300">{{ link.label }}</Link>
                    </li>
                </ul>
            </div>

            <div class="space-y-5">
                <div>
                    <p class="flex items-center gap-2 font-display text-sm font-extrabold uppercase text-white">
                        <Download :size="16" class="text-blue-400" />
                        Download
                    </p>
                    <Link :href="route('download')" class="btn-ghost btn-sm mt-3 w-full normal-case tracking-normal">
                        <Monitor :size="16" />
                        Windows
                    </Link>
                </div>
                <div>
                    <p class="flex items-center gap-2 font-display text-sm font-extrabold uppercase text-white">
                        <CircleHelp :size="16" class="text-blue-400" />
                        Tem dúvidas?
                    </p>
                    <Link :href="account ? route('user.tickets.index') : route('info')" class="btn-primary btn-sm mt-3 w-full normal-case tracking-normal">
                        {{ account ? 'Abrir suporte' : 'Ver informações' }}
                    </Link>
                </div>
            </div>
        </div>

        <div class="border-t border-zinc-800/80 py-5 text-center text-xs text-zinc-500">
            Copyright {{ year }} {{ name }}. Todos os direitos reservados.
            <span class="mx-2 text-zinc-700">·</span>
            <a href="https://mucrm.com.br" target="_blank" rel="noopener" class="hover:text-blue-400">Powered by MUCRM Web 5.0</a>
        </div>
    </footer>
</template>
