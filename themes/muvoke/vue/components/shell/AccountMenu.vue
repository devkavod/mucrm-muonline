<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { ChevronDown, ChevronRight, LogIn, LogOut, UserRound } from 'lucide-vue-next'
import { useDropdown } from '../../lib/dropdown'
import { openLogin } from '../../lib/login'

const props = defineProps({
    account: { type: Object, default: null },
})

const { open, root, toggle } = useDropdown()

const links = computed(() => (props.account?.links || []).map((item) => ({
    ...item,
    href: route(item.route),
    leave: item.route === 'user.logout',
})))
</script>

<template>
    <button v-if="!account" type="button" class="btn-ghost btn-sm" @click="openLogin">
        <LogIn :size="16" />
        Entrar
    </button>

    <div v-else ref="root" class="relative">
        <button type="button" class="btn-ghost btn-sm" :aria-expanded="open" @click="toggle">
            <UserRound :size="16" />
            <span class="max-w-[120px] truncate">{{ account.name || 'Minha conta' }}</span>
            <ChevronDown :size="14" :class="['transition-transform', open ? 'rotate-180' : '']" />
        </button>

        <div v-if="open" class="absolute right-0 top-full z-50 mt-3 w-[300px] rounded-2xl border border-zinc-800 bg-zinc-950 shadow-[0_30px_60px_-20px_rgba(0,0,0,0.95)]">
            <div class="border-b border-zinc-800 p-4">
                <p class="eyebrow">Minha conta</p>
                <p class="mt-1.5 truncate font-display text-lg font-extrabold text-white">{{ account.name }}</p>
                <dl class="mt-3 grid grid-cols-2 gap-2 text-xs">
                    <div v-if="account.plan" class="rounded-xl bg-zinc-900 px-3 py-2">
                        <dt class="text-zinc-500">Plano</dt>
                        <dd class="mt-0.5 font-bold uppercase text-blue-400">{{ account.plan }}</dd>
                    </div>
                    <div v-if="account.expires" class="rounded-xl bg-zinc-900 px-3 py-2">
                        <dt class="text-zinc-500">Expira em</dt>
                        <dd class="mt-0.5 text-zinc-100">{{ account.expires }}</dd>
                    </div>
                    <div v-for="coin in account.coins" :key="coin.name" class="rounded-xl bg-zinc-900 px-3 py-2">
                        <dt class="truncate text-zinc-500">{{ coin.name }}</dt>
                        <dd class="mt-0.5 font-bold text-white">{{ coin.value }}</dd>
                    </div>
                </dl>
            </div>
            <nav class="p-2">
                <Link
                    v-for="item in links"
                    :key="item.route"
                    :href="item.href"
                    :class="[
                        'flex items-center justify-between rounded-xl px-3 py-2 text-sm font-semibold transition-colors',
                        item.leave ? 'text-zinc-500 hover:bg-blood-950/60 hover:text-blood-300' : 'text-zinc-200 hover:bg-zinc-900 hover:text-white',
                    ]"
                >
                    {{ item.label }}
                    <LogOut v-if="item.leave" :size="15" />
                    <ChevronRight v-else :size="15" class="text-zinc-600" />
                </Link>
            </nav>
        </div>
    </div>
</template>
