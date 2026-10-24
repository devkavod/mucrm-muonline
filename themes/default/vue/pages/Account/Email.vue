<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { emailSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const form = useForm({ old_email: '', email: '' })

function submit() {
    if (rejectInvalid(form, emailSchema)) return
    form.post(route('user.email.update'))
}
</script>

<template>
    <Page title="Alterar email" :back="route('user.panel')">
        <form @submit.prevent="submit">
            <Field label="Email antigo" name="old_email" :error="form.errors.old_email"><input v-model="form.old_email" type="email" /></Field>
            <Field label="Novo email" name="email" :error="form.errors.email"><input v-model="form.email" type="email" /></Field>
            <button :disabled="form.processing">Confirmar</button>
        </form>
    </Page>
</template>
