<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import Shell from './Shell.vue'

const page = usePage()
const account = computed(() => page.props.shell?.account)

const links = computed(() => (account.value?.links || []).map((item) => {
    const href = route(item.route)

    return {
        ...item,
        href,
        leave: item.route === 'user.logout',
        on: !item.route.endsWith('logout') && page.url.split('?')[0] === new URL(href, window.location.origin).pathname,
    }
}))
</script>

<template>
    <Shell>
        <div class="mx-auto grid w-full max-w-[1400px] items-start gap-8 px-4 py-12 sm:px-6 lg:grid-cols-[280px_1fr] lg:py-16">
            <aside v-if="account" class="card overflow-hidden lg:sticky lg:top-24">
                <div class="border-b border-zinc-800 p-5">
                    <p class="eyebrow">Painel de controle</p>
                    <p class="mt-2 truncate font-display text-xl font-extrabold text-white">{{ account.name }}</p>
                    <dl class="mt-4 space-y-2 text-xs">
                        <div v-if="account.plan" class="flex justify-between gap-3">
                            <dt class="text-zinc-500">Plano</dt>
                            <dd class="font-bold uppercase tracking-wider text-blue-400">{{ account.plan }}</dd>
                        </div>
                        <div v-if="account.expires" class="flex justify-between gap-3">
                            <dt class="text-zinc-500">Expira em</dt>
                            <dd class="text-zinc-200">{{ account.expires }}</dd>
                        </div>
                        <div v-for="coin in account.coins" :key="coin.name" class="flex justify-between gap-3">
                            <dt class="text-zinc-500">{{ coin.name }}</dt>
                            <dd class="font-semibold text-zinc-100">{{ coin.value }}</dd>
                        </div>
                    </dl>
                </div>
                <nav class="p-2">
                    <Link
                        v-for="item in links"
                        :key="item.route"
                        :href="item.href"
                        :class="[
                            'flex items-center justify-between rounded-xl border-l-2 px-3 py-2.5 text-sm font-semibold transition-colors',
                            item.on ? 'border-blue-400 bg-blue-950/50 text-blue-300' : 'border-transparent',
                            item.leave ? 'text-zinc-500 hover:text-blood-300' : !item.on ? 'text-zinc-400 hover:bg-zinc-900 hover:text-white' : '',
                        ]"
                    >
                        {{ item.label }}
                        <span class="text-zinc-600">›</span>
                    </Link>
                </nav>
            </aside>

            <div :class="['min-w-0 space-y-8', account ? '' : 'lg:col-span-2']">
                <slot />
            </div>
        </div>
    </Shell>
</template>
