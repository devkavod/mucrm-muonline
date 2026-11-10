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

function digitsOnly(event) {
    form.pid = event.target.value.replace(/\D/g, '').slice(0, 7)
}

function submit() {
    if (rejectInvalid(form, pidSchema)) return
    form.post(route('user.pid.update'))
}
</script>

<template>
    <Page title="Personal ID" description="O Personal ID é pedido em ações de segurança da conta. Guarde-o bem." :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <form class="max-w-xl space-y-4" novalidate @submit.prevent="submit">
            <Field label="Novo Personal ID" name="pid" :error="form.errors.pid" hint="7 números.">
                <input :value="form.pid" inputmode="numeric" maxlength="7" autocomplete="off" placeholder="0000000" @input="digitsOnly" />
            </Field>
            <div class="pt-2">
                <button type="submit" :disabled="form.processing">{{ form.processing ? 'Salvando...' : 'Salvar Personal ID' }}</button>
            </div>
        </form>
    </Page>
</template>
