<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed, ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { src } from '@mucrm/asset'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { when } from '../../lib/list'
import { replySchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const props = defineProps(['ticket', 'messages'])

const departments = {
    financial: 'Financeiro & Compras',
    technical: 'Problemas Técnicos & Erros',
    bugs: 'Reportar Bugs',
    complaints: 'Denúncias & Revisão de Ban',
}

const status = {
    open: ['Aberto', 'border-emerald-500/20 bg-emerald-500/10 text-emerald-500'],
    answered: ['Respondido', 'border-amber-500/20 bg-amber-500/10 text-amber-500'],
    closed: ['Fechado', 'border-zinc-700 bg-zinc-800 text-zinc-500'],
}

const form = useForm({ message: '' })
const image = ref(false)

const list = computed(() => (Array.isArray(props.messages) ? props.messages : []))
const badge = computed(() => status[props.ticket?.status] || status.closed)

function text(message) {
    return String(message.message || '').replace(/<br\s*\/?>/gi, '\n')
}

function submit() {
    if (rejectInvalid(form, replySchema)) {
        return
    }

    form.post(route('user.tickets.reply', { ticket: props.ticket.id }))
}
</script>

<template>
    <Page :title="ticket?.subject || 'Chamado'" :back="route('user.tickets.index')">
        <div class="flex flex-wrap items-center gap-2 rounded border border-zinc-900 bg-zinc-900/40 p-4">
            <span class="rounded border border-zinc-700 bg-zinc-800 px-2 py-0.5 text-xs font-semibold uppercase tracking-wider text-zinc-300">{{ departments[ticket?.department] || ticket?.department }}</span>
            <span :class="`rounded border px-2 py-0.5 text-xs font-semibold uppercase tracking-wider ${badge[1]}`">{{ badge[0] }}</span>
        </div>
        <div v-if="ticket?.image" class="space-y-3">
            <button type="button" class="rounded border border-zinc-800 bg-zinc-900 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-zinc-800" @click="image = !image">{{ image ? 'Ocultar Anexo' : 'Visualizar Anexo' }}</button>
            <img v-if="image" :src="src(`platform/tickets/${ticket.image}`)" alt="Anexo do Chamado" class="aspect-video w-full rounded" />
        </div>
        <div class="max-h-[500px] space-y-4 overflow-y-auto pr-2">
            <article
                v-for="(message, index) in list"
                :key="message.id || index"
                :class="`max-w-[85%] space-y-1 ${message.sender_type === 'player' ? 'ml-auto' : 'mr-auto'}`"
            >
                <p
                    :class="`w-full rounded-2xl border p-4 text-sm shadow ${message.sender_type === 'player' ? 'rounded-tr-sm border-zinc-800 bg-zinc-900 text-zinc-200' : 'rounded-tl-sm border-zinc-700 bg-zinc-800/80 text-zinc-100'}`"
                    style="white-space: pre-wrap"
                >{{ text(message) }}</p>
                <p :class="`px-1 text-[10px] ${message.sender_type === 'player' ? 'text-right text-zinc-600' : 'font-semibold text-amber-500'}`">{{ message.sender_type === 'player' ? 'Você' : 'Staff' }} · {{ when(message.created_at) }}</p>
            </article>
        </div>
        <form v-if="ticket?.status !== 'closed'" class="space-y-3 border-t border-zinc-900 pt-4" @submit.prevent="submit">
            <Field label="Sua Resposta" name="message" :error="form.errors.message">
                <textarea v-model="form.message" rows="4" placeholder="Digite sua resposta ou informações adicionais aqui..." />
            </Field>
            <div class="flex justify-end">
                <button type="submit" :disabled="form.processing">Enviar Resposta</button>
            </div>
        </form>
        <p v-else class="rounded border border-dashed border-zinc-800 bg-zinc-900/20 p-4 text-center text-sm text-zinc-600">Este ticket foi marcado como resolvido e encerrado. Não é possível enviar novas respostas.</p>
    </Page>
</template>
