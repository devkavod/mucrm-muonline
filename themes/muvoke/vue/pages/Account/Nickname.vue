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
    <Page
        title="Alterar nickname"
        :description="`Nome atual: ${character.Name}`"
        :crumbs="[{ label: 'Painel', href: route('user.panel') }, { label: character.Name, href: route('user.character.profile', { name: character.Name }) }]"
    >
        <form class="max-w-xl space-y-4" novalidate @submit.prevent="submit">
            <Field label="Novo nickname" name="nickname" :error="form.errors.nickname" hint="4 a 10 letras e números.">
                <input v-model="form.nickname" maxlength="10" autocomplete="off" spellcheck="false" placeholder="Novo nome" />
            </Field>
            <div class="pt-2">
                <button type="submit" :disabled="form.processing">{{ form.processing ? 'Salvando...' : 'Alterar nickname' }}</button>
            </div>
        </form>
    </Page>
</template>
