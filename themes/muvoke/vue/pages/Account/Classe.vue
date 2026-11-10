<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { classeSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const props = defineProps(['character', 'classes'])

const form = useForm({ classe: String(props.character.Class ?? '') })

function submit() {
    if (rejectInvalid(form, classeSchema)) return
    form.post(route('user.character.profile.classe.update', { name: props.character.Name }))
}

const options = computed(() => Object.entries(props.classes || {}).filter(([, item]) => item?.active))
</script>

<template>
    <Page title="Alterar classe" :back="route('user.character.profile', { name: character.Name })">
        <form @submit.prevent="submit">
            <Field label="Classe" name="classe" :error="form.errors.classe">
                <select v-model="form.classe">
                    <option v-for="[id, item] in options" :key="id" :value="id">{{ item.name }}</option>
                </select>
            </Field>
            <button :disabled="form.processing">Confirmar</button>
        </form>
    </Page>
</template>
