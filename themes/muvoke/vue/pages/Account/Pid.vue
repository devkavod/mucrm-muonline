<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { pidSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const form = useForm({ pid: '' })

function submit() {
    if (rejectInvalid(form, pidSchema)) return
    form.post(route('user.pid.update'))
}
</script>

<template>
    <Page title="Alterar Personal ID" :back="route('user.panel')">
        <form @submit.prevent="submit">
            <Field label="Novo PID" name="pid" :error="form.errors.pid"><input v-model="form.pid" /></Field>
            <button :disabled="form.processing">Confirmar</button>
        </form>
    </Page>
</template>
