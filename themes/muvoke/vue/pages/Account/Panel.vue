<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import Page from '../../components/Page.vue'
import { portrait } from '../../lib/list'

const props = defineProps(['coins', 'characters', 'classes', 'alter_email', 'alter_password', 'alter_pid'])

const list = computed(() => (Array.isArray(props.characters) ? props.characters : []))
const wallet = computed(() => (Array.isArray(props.coins) ? props.coins : []))
const action = 'rounded border border-zinc-700 bg-zinc-800 px-2.5 py-2 text-center text-sm text-zinc-100 hover:bg-zinc-700'
</script>

<template>
    <Page title="Minha Conta">
        <div class="grid grid-cols-2 gap-4 py-4 md:grid-cols-4">
            <Link v-if="alter_email" :href="route('user.email')" :class="action">Email</Link>
            <Link v-if="alter_password" :href="route('user.password')" :class="action">Senha</Link>
            <Link v-if="alter_pid" :href="route('user.pid')" :class="action">Personal ID</Link>
            <Link :href="route('user.tickets.index')" :class="action">Suporte</Link>
        </div>
        <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <template v-if="wallet.length">
                <article v-for="coin in wallet" :key="coin.coin || coin.name" class="flex flex-col items-center justify-center rounded border border-zinc-800 bg-zinc-900/50 p-4">
                    <span class="text-xs uppercase tracking-widest text-zinc-500">{{ coin.name }}</span>
                    <span class="text-xl font-bold text-zinc-100">{{ coin.value }}</span>
                </article>
            </template>
            <p v-else class="text-sm italic">Nenhuma moeda configurada.</p>
        </div>
        <h2 class="pt-6 text-xs font-semibold uppercase tracking-wider text-zinc-400">Meus Personagens</h2>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <template v-if="list.length">
                <article v-for="character in list" :key="character.Name" class="rounded border border-zinc-800 bg-zinc-900">
                    <div class="flex flex-col items-center p-6 text-center">
                        <img :src="portrait(character.Avatar)" alt="" class="mb-4 h-20 w-20 rounded border border-zinc-800 object-cover" />
                        <h3 class="truncate text-lg font-bold text-zinc-100">{{ character.Name }}</h3>
                        <p class="mt-1 text-xs text-zinc-300">{{ classes?.[character.Class]?.name }}</p>
                        <Link :href="route('user.character.profile', { name: character.Name })" class="mt-5 rounded border border-zinc-700 bg-zinc-800 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-300 hover:bg-zinc-700 hover:text-zinc-100">Gerenciar</Link>
                    </div>
                </article>
            </template>
            <p v-else class="col-span-full rounded border border-dashed border-zinc-800 py-10 text-center text-zinc-500">Você ainda não possui personagens nesta conta.</p>
        </div>
    </Page>
</template>
