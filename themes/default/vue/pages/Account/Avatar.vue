<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { avatarSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const props = defineProps(['character'])

const form = useForm({ avatar_image: null })

function submit() {
    if (rejectInvalid(form, avatarSchema)) return
    form.post(route('user.character.profile.avatar.update', { name: props.character.Name }), { forceFormData: true })
}
</script>

<template>
    <Page title="Atualizar avatar" :back="route('user.character.profile', { name: character.Name })">
        <form @submit.prevent="submit">
            <Field label="Imagem" name="avatar_image" :error="form.errors.avatar_image">
                <input type="file" accept="image/png,image/jpeg,image/gif" @change="form.avatar_image = $event.target.files?.[0] ?? null" />
            </Field>
            <button :disabled="form.processing">Enviar</button>
        </form>
    </Page>
</template>
