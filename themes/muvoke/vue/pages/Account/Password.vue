<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { passwordSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const form = useForm({ old_password: '', password: '' })

function submit() {
    if (rejectInvalid(form, passwordSchema)) return
    form.post(route('user.password.update'))
}
</script>

<template>
    <Page title="Alterar senha" :back="route('user.panel')">
        <form @submit.prevent="submit">
            <Field label="Senha antiga" name="old_password" :error="form.errors.old_password"><input v-model="form.old_password" type="password" /></Field>
            <Field label="Nova senha" name="password" :error="form.errors.password"><input v-model="form.password" type="password" /></Field>
            <button :disabled="form.processing">Confirmar</button>
        </form>
    </Page>
</template>
