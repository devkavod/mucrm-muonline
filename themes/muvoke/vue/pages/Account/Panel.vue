<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import Page from '../../components/Page.vue'
import { portrait } from '../../lib/list'

const props = defineProps(['coins', 'characters', 'classes', 'alter_email', 'alter_password', 'alter_pid'])

const page = usePage()
const name = computed(() => page.props.shell?.account?.name || '')

const list = computed(() => (Array.isArray(props.characters) ? props.characters : []))
const wallet = computed(() => (Array.isArray(props.coins) ? props.coins : []))
</script>

<template>
    <Page :title="name ? `Olá, ${name}` : 'Minha conta'" description="Seus saldos e personagens. Use o menu ao lado para gerenciar a conta.">
        <div v-if="wallet.length" class="grid grid-cols-2 gap-3 md:grid-cols-4">
            <div v-for="coin in wallet" :key="coin.coin || coin.name" class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-4">
                <p class="truncate text-xs text-zinc-500">{{ coin.name }}</p>
                <p class="mt-1 truncate font-display text-2xl font-extrabold text-white">{{ coin.value }}</p>
            </div>
        </div>
        <p v-else class="text-sm text-zinc-500">Nenhuma moeda configurada.</p>
    </Page>

    <section class="card overflow-hidden">
        <div class="card-head">
            <h2 class="card-title">Meus personagens</h2>
            <span class="chip">{{ list.length }}</span>
        </div>

        <div v-if="list.length" class="grid gap-4 p-5 sm:grid-cols-2 xl:grid-cols-3">
            <Link
                v-for="character in list"
                :key="character.Name"
                :href="route('user.character.profile', { name: character.Name })"
                class="group flex items-center gap-4 rounded-2xl border border-zinc-800 bg-black/25 p-4 transition-all hover:-translate-y-0.5 hover:border-blue-500/50"
            >
                <img :src="portrait(character.Avatar)" alt="" class="h-16 w-16 shrink-0 rounded-xl border border-zinc-800 object-cover" />
                <span class="min-w-0 flex-1">
                    <span class="block truncate font-display text-base font-extrabold text-white group-hover:text-blue-300">{{ character.Name }}</span>
                    <span class="block truncate text-xs text-zinc-500">{{ classes?.[character.Class]?.name }}</span>
                    <span class="mt-2 inline-block font-display text-[11px] font-bold uppercase text-blue-400">Gerenciar ›</span>
                </span>
            </Link>
        </div>
        <div v-else class="p-5">
            <p class="empty">Você ainda não possui personagens nesta conta.</p>
        </div>
    </section>
</template>
