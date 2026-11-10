<script setup>
import { useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import Field from '@theme/components/Field.vue'
import { exchangeSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

defineProps(['info', 'discount', 'receive'])

const form = useForm({ quantity: '' })

function submit() {
    if (rejectInvalid(form, exchangeSchema)) return
    form.post(route('plugins.coin.trade'))
}
</script>

<template>
    <Page title="Troca de Moedas" :back="route('user.panel')">
        <p class="rounded bg-amber-400/10 p-3 text-sm text-amber-600">
            A cada {{ info?.quantity_remove }} {{ discount?.name }}, você receberá {{ info?.quantity_receive }} {{ receive?.name }}.
        </p>
        <form class="mx-auto max-w-md space-y-4" @submit.prevent="submit">
            <Field label="Digite a quantidade" name="quantity" :error="form.errors.quantity">
                <input v-model="form.quantity" placeholder="0" />
            </Field>
            <div class="flex justify-center"><button type="submit" :disabled="form.processing">Confirmar Troca</button></div>
        </form>
    </Page>
</template>
