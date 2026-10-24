<script setup>
import { useForm, usePage } from '@inertiajs/vue3'
import Field from '../components/Field.vue'
import Page from '../components/Page.vue'
import { registerSchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'

const { old } = usePage().props
const previous = old && typeof old === 'object' ? old : {}

const form = useForm({
    name: typeof previous.name === 'string' ? previous.name : '',
    account: typeof previous.account === 'string' ? previous.account : '',
    email: typeof previous.email === 'string' ? previous.email : '',
    password: '',
    password_confirmation: '',
    personal_id: typeof previous.personal_id === 'string' ? previous.personal_id : '',
})

function submit() {
    if (rejectInvalid(form, registerSchema)) return
    form.post(route('register.store'))
}
</script>

<template>
    <Page title="Cadastrar">
        <form @submit.prevent="submit">
            <Field label="Nome" name="name" :error="form.errors.name"><input v-model="form.name" /></Field>
            <Field label="Conta" name="account" :error="form.errors.account"><input v-model="form.account" /></Field>
            <Field label="Email" name="email" :error="form.errors.email"><input v-model="form.email" type="email" /></Field>
            <Field label="Senha" name="password" :error="form.errors.password"><input v-model="form.password" type="password" /></Field>
            <Field label="Confirme a senha" name="password_confirmation" :error="form.errors.password_confirmation"><input v-model="form.password_confirmation" type="password" /></Field>
            <Field label="Personal ID" name="personal_id" :error="form.errors.personal_id"><input v-model="form.personal_id" /></Field>
            <button :disabled="form.processing">Registrar</button>
        </form>
    </Page>
</template>
