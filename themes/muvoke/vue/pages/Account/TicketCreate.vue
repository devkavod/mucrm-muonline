<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { ticketSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const departments = [
    ['financial', 'Financeiro & Compras'],
    ['technical', 'Problemas Técnicos & Erros'],
    ['bugs', 'Reportar Bugs'],
    ['complaints', 'Denúncias & Revisão de Ban'],
]

const form = useForm({ subject: '', department: '', message: '', file: null })

function submit() {
    if (rejectInvalid(form, ticketSchema)) {
        return
    }

    form.post(route('user.tickets.store'), { forceFormData: true })
}
</script>

<template>
    <Page title="Criar Novo Chamado" :back="route('user.tickets.index')">
        <form class="space-y-4" @submit.prevent="submit">
            <Field label="Assunto do Chamado" name="subject" :error="form.errors.subject">
                <input v-model="form.subject" placeholder="Ex: Não recebi meus Golds / Erro ao conectar" />
            </Field>
            <Field label="Anexar Arquivo" name="file" :error="form.errors.file">
                <input type="file" accept="image/png,image/jpeg,image/gif,image/webp" @change="form.file = $event.target.files?.[0] ?? null" />
            </Field>
            <Field label="Departamento" name="department" :error="form.errors.department">
                <select v-model="form.department">
                    <option value="">Selecione o departamento responsável...</option>
                    <option v-for="[value, label] in departments" :key="value" :value="value">{{ label }}</option>
                </select>
            </Field>
            <Field label="Mensagem / Descrição do Problema" name="message" :error="form.errors.message">
                <textarea v-model="form.message" rows="5" placeholder="Descreva detalhadamente o que aconteceu para que nossa equipe possa te ajudar..." />
            </Field>
            <button type="submit" :disabled="form.processing">Abrir Ticket</button>
        </form>
    </Page>
</template>
