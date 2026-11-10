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
    <Page title="Alterar e-mail" description="Confirme o e-mail atual e informe o novo endereço." :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <form class="max-w-xl space-y-4" novalidate @submit.prevent="submit">
            <Field label="E-mail atual" name="old_email" :error="form.errors.old_email">
                <input v-model="form.old_email" type="email" autocomplete="email" placeholder="voce@email.com" />
            </Field>
            <Field label="Novo e-mail" name="email" :error="form.errors.email" hint="Será usado para recuperar a sua senha.">
                <input v-model="form.email" type="email" autocomplete="email" placeholder="novo@email.com" />
            </Field>
            <div class="pt-2">
                <button type="submit" :disabled="form.processing">{{ form.processing ? 'Salvando...' : 'Salvar e-mail' }}</button>
            </div>
        </form>
    </Page>
</template>
