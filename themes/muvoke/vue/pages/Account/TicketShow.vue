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
    open: ['Aberto', 'chip-ok'],
    answered: ['Respondido', 'chip-gold'],
    closed: ['Fechado', 'chip'],
}

const form = useForm({ message: '' })
const image = ref(false)

const list = computed(() => (Array.isArray(props.messages) ? props.messages : []))
const badge = computed(() => status[props.ticket?.status] || status.closed)

function text(message) {
    return String(message.message || '').replace(/<br\s*\/?>/gi, '\n')
}

function mine(message) {
    return message.sender_type === 'player'
}

function submit() {
    if (rejectInvalid(form, replySchema)) {
        return
    }

    form.post(route('user.tickets.reply', { ticket: props.ticket.id }), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}
</script>

<template>
    <Page
        :title="ticket?.subject || 'Chamado'"
        :crumbs="[{ label: 'Painel', href: route('user.panel') }, { label: 'Suporte', href: route('user.tickets.index') }]"
    >
        <template #actions>
            <div class="flex flex-wrap gap-2">
                <span class="chip">{{ departments[ticket?.department] || ticket?.department }}</span>
                <span :class="badge[1]">{{ badge[0] }}</span>
            </div>
        </template>

        <div v-if="ticket?.image">
            <button type="button" class="btn-soft btn-sm" @click="image = !image">{{ image ? 'Ocultar anexo' : 'Ver anexo' }}</button>
            <img v-if="image" :src="src(`platform/tickets/${ticket.image}`)" alt="Anexo do chamado" class="mt-3 max-h-[480px] rounded-2xl border border-zinc-800 object-contain" />
        </div>

        <div class="max-h-[560px] space-y-4 overflow-y-auto rounded-2xl border border-zinc-800 bg-black/25 p-4 sm:p-5">
            <article v-for="(message, index) in list" :key="message.id || index" :class="['flex max-w-[85%] flex-col gap-1', mine(message) ? 'ml-auto items-end' : 'mr-auto items-start']">
                <p
                    :class="[
                        'rounded-2xl px-4 py-3 text-sm leading-relaxed',
                        mine(message) ? 'rounded-br-md bg-zinc-800 text-zinc-100' : 'rounded-bl-md border border-blue-500/30 bg-blue-950/60 text-zinc-100',
                    ]"
                    style="white-space: pre-wrap"
                >{{ text(message) }}</p>
                <p :class="['px-1 text-[11px]', mine(message) ? 'text-zinc-500' : 'font-semibold text-blue-400']">{{ mine(message) ? 'Você' : 'Equipe' }} · {{ when(message.created_at) }}</p>
            </article>
            <p v-if="!list.length" class="py-6 text-center text-sm text-zinc-500">Nenhuma mensagem ainda.</p>
        </div>

        <form v-if="ticket?.status !== 'closed'" class="space-y-3" novalidate @submit.prevent="submit">
            <Field label="Sua resposta" name="message" :error="form.errors.message">
                <textarea v-model="form.message" rows="4" placeholder="Escreva sua resposta..." />
            </Field>
            <div class="flex justify-end">
                <button type="submit" :disabled="form.processing">{{ form.processing ? 'Enviando...' : 'Enviar resposta' }}</button>
            </div>
        </form>
        <p v-else class="empty py-6">Este chamado foi encerrado. Para continuar, abra um novo chamado.</p>
    </Page>
</template>
