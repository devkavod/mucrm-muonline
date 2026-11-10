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
    { id: 'open', label: 'Abertos', chip: 'chip-ok', status: 'Aberto' },
    { id: 'answered', label: 'Respondidos', chip: 'chip-gold', status: 'Respondido' },
    { id: 'closed', label: 'Fechados', chip: 'chip', status: 'Fechado' },
]

const groups = computed(() => ({
    open: Array.isArray(props.tickets_open) ? props.tickets_open : [],
    answered: Array.isArray(props.tickets_answered) ? props.tickets_answered : [],
    closed: Array.isArray(props.tickets_closed) ? props.tickets_closed : [],
}))

const tab = ref(groups.value.answered.length ? 'answered' : 'open')
const current = computed(() => tabs.find((item) => item.id === tab.value))
const list = computed(() => groups.value[tab.value] || [])
</script>

<template>
    <Page title="Suporte" description="Fale com a equipe. Acompanhe aqui as respostas dos seus chamados." :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <template #actions>
            <Link :href="route('user.tickets.create')" class="btn-primary btn-sm">Abrir chamado</Link>
        </template>

        <div class="tabs">
            <button v-for="item in tabs" :key="item.id" type="button" :class="tab === item.id ? 'tab-on' : 'tab'" @click="tab = item.id">
                {{ item.label }}
                <span class="ml-1 opacity-70">{{ groups[item.id].length }}</span>
            </button>
        </div>

        <p v-if="!list.length" class="empty">Nenhum chamado {{ current.label.toLowerCase().replace(/s$/, '') }}.</p>

        <ul v-else class="space-y-3">
            <li v-for="ticket in list" :key="ticket.id">
                <Link
                    :href="route('user.tickets.show', { ticket: ticket.id })"
                    class="group flex items-center justify-between gap-4 rounded-2xl border border-zinc-800 bg-black/25 p-4 transition-colors hover:border-blue-500/50"
                >
                    <span class="min-w-0">
                        <span class="flex flex-wrap items-center gap-2">
                            <span :class="current.chip">{{ current.status }}</span>
                            <span class="chip">{{ departments[ticket.department] || ticket.department }}</span>
                        </span>
                        <span class="mt-2 block truncate font-semibold text-zinc-100 group-hover:text-blue-300">{{ ticket.subject }}</span>
                        <span class="mt-0.5 block text-xs text-zinc-500">Atualizado em {{ when(ticket.updated_at) }} · {{ ticket.messages_count }} mensagens</span>
                    </span>
                    <span class="shrink-0 font-display text-[11px] font-bold uppercase text-blue-400">Abrir ›</span>
                </Link>
            </li>
        </ul>
    </Page>
</template>
