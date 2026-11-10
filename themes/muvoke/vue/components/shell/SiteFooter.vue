<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    menu: { type: Array, default: () => [] },
    account: { type: Object, default: null },
    logo: { type: String, default: '' },
    name: { type: String, default: '' },
    year: { type: [String, Number], default: '' },
})

const columns = computed(() => [
    {
        title: 'Site',
        links: props.menu.slice(0, 6).map((item) => ({ label: item.label, href: item.href })),
    },
    {
        title: 'Conta',
        links: props.account
            ? (props.account.links || []).map((item) => ({ label: item.label, href: route(item.route) }))
            : [
                { label: 'Criar conta', href: route('register') },
                { label: 'Recuperar senha', href: route('recover.password') },
            ],
    },
    {
        title: 'Informações',
        links: [
            { label: 'Sobre o servidor', href: route('info') },
            { label: 'Rankings', href: route('rankings') },
            { label: 'Jogadores online', href: route('players.online') },
            { label: 'Notícias', href: route('posts.all') },
        ],
    },
])
</script>

<template>
    <footer class="border-t border-zinc-800 bg-[#100e0b]">
        <div class="mx-auto grid max-w-[1400px] gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-[0.9fr_1fr_1fr_1fr_auto]">
            <div>
                <img v-if="logo" :src="logo" :alt="name" class="h-16 w-auto" />
                <p v-else class="display text-2xl">{{ name }}</p>
            </div>

            <div v-for="column in columns" :key="column.title">
                <p class="font-display text-sm font-extrabold uppercase text-white">{{ column.title }}</p>
                <ul class="mt-4 space-y-2 text-sm">
                    <li v-for="link in column.links" :key="link.href">
                        <Link :href="link.href" class="text-zinc-400 transition-colors hover:text-blue-300">{{ link.label }}</Link>
                    </li>
                </ul>
            </div>

            <div class="space-y-5 sm:w-48">
                <div>
                    <p class="font-display text-sm font-extrabold uppercase text-white">Download</p>
                    <Link :href="route('download')" class="btn-ghost btn-sm mt-3 w-full">Baixar o jogo</Link>
                </div>
                <div>
                    <p class="font-display text-sm font-extrabold uppercase text-white">Tem dúvidas?</p>
                    <Link :href="account ? route('user.tickets.index') : route('info')" class="btn-primary btn-sm mt-3 w-full">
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
