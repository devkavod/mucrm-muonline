<script setup>
import { useForm, usePage } from '@inertiajs/vue3'
import Field from '../components/Field.vue'
import Page from '../components/Page.vue'
import { recoverySchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'

const { old } = usePage().props
const previous = old && typeof old === 'object' ? old : {}

const form = useForm({
    email: typeof previous.email === 'string' ? previous.email : '',
})

function submit() {
    if (rejectInvalid(form, recoverySchema)) return
    form.post(route('recover.password.send'))
}
</script>

<template>
    <Page title="Recuperar senha">
        <form @submit.prevent="submit">
            <Field label="Email" name="email" :error="form.errors.email"><input v-model="form.email" type="email" /></Field>
            <button :disabled="form.processing">Enviar solicitação</button>
        </form>
    </Page>
</template>
