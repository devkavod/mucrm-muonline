<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed, ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import Page from '../../components/Page.vue'
import { when } from '../../lib/list'

const props = defineProps(['tickets_open', 'tickets_answered', 'tickets_closed'])

const departments = {
    financial: 'Financeiro & Compras',
    technical: 'Problemas Técnicos & Erros',
    bugs: 'Reportar Bugs',
    complaints: 'Denúncias & Revisão de Ban',
}

const tabs = [
    ['open', 'Aberto', 'border-zinc-500'],
    ['answered', 'Respondido', 'border-amber-500'],
    ['closed', 'Fechado', 'border-zinc-700'],
]

const badges = {
    open: 'border-emerald-500/20 bg-emerald-500/10 text-emerald-500',
    answered: 'border-amber-500/20 bg-amber-500/10 text-amber-500',
    closed: 'border-zinc-700 bg-zinc-800/50 text-zinc-500',
}

const groups = computed(() => ({
    open: Array.isArray(props.tickets_open) ? props.tickets_open : [],
    answered: Array.isArray(props.tickets_answered) ? props.tickets_answered : [],
    closed: Array.isArray(props.tickets_closed) ? props.tickets_closed : [],
}))

const tab = ref('open')
const list = computed(() => groups.value[tab.value] || [])
const noun = computed(() => (tab.value === 'open' ? 'aberto' : tab.value === 'answered' ? 'respondido' : 'fechado'))
</script>

<template>
    <Page title="Suporte">
        <div class="flex flex-col items-start justify-between gap-4 rounded border border-zinc-900 bg-zinc-900/40 p-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-zinc-200">Suporte</h2>
                <p class="text-xs text-zinc-500">Gerencie seus chamados abertos com a nossa equipe de administração.</p>
            </div>
            <Link :href="route('user.tickets.create')" class="rounded border border-zinc-700 bg-zinc-800 px-4 py-2.5 text-sm font-medium text-zinc-100 hover:bg-zinc-700">Abrir Ticket</Link>
        </div>
        <div class="flex items-center gap-2 border-b border-zinc-800 p-1">
            <button
                v-for="[key, label, active] in tabs"
                :key="key"
                type="button"
                :class="`flex items-center gap-2 rounded-t border-b-2 px-4 py-2.5 text-sm font-medium ${tab === key ? `${active} bg-zinc-900/60 text-zinc-100` : 'border-transparent text-zinc-500 hover:text-zinc-300'}`"
                @click="tab = key"
            >
                {{ label }}
                <span class="rounded border border-zinc-700 bg-zinc-800 px-1.5 py-0.5 text-xs font-bold text-zinc-400">{{ groups[key].length }}</span>
            </button>
        </div>
        <p v-if="list.length === 0" class="rounded border-2 border-dashed border-zinc-900 py-12 text-center text-sm text-zinc-600">Nenhum chamado {{ noun }} encontrado.</p>
        <div v-else class="space-y-3">
            <article v-for="ticket in list" :key="ticket.id" class="flex items-center justify-between gap-4 rounded border border-zinc-900 bg-zinc-900/50 p-4">
                <div class="min-w-0">
                    <span :class="`rounded border px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider ${badges[tab]}`">{{ departments[ticket.department] || ticket.department }}</span>
                    <h3 class="mt-1.5 truncate text-sm font-semibold text-zinc-200">{{ ticket.subject }}</h3>
                    <p class="mt-1 text-[11px] text-zinc-400">Atualizado em: {{ when(ticket.updated_at) }} · {{ ticket.messages_count }} Mensagens</p>
                </div>
                <Link :href="route('user.tickets.show', { ticket: ticket.id })" class="shrink-0 rounded border border-zinc-800 bg-zinc-950 px-3 py-2 text-xs font-semibold uppercase tracking-wider text-zinc-400 hover:text-zinc-100">Ver</Link>
            </article>
        </div>
    </Page>
</template>
