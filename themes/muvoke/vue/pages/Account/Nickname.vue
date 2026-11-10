<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { nicknameSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const props = defineProps(['character'])

const form = useForm({ nickname: '' })

function submit() {
    if (rejectInvalid(form, nicknameSchema)) return
    form.post(route('user.character.profile.nickname.update', { name: props.character.Name }))
}
</script>

<template>
    <Page title="Alterar nickname" :back="route('user.character.profile', { name: character.Name })">
        <form @submit.prevent="submit">
            <Field label="Novo nickname" name="nickname" :error="form.errors.nickname"><input v-model="form.nickname" /></Field>
            <button :disabled="form.processing">Confirmar</button>
        </form>
    </Page>
</template>
