<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { moveSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const props = defineProps(['character', 'maps'])

const form = useForm({ move: String(props.character.MapNumber ?? '') })

function submit() {
    if (rejectInvalid(form, moveSchema)) return
    form.post(route('user.character.profile.move.update', { name: props.character.Name }))
}

const options = computed(() => Object.entries(props.maps || {}).filter(([, map]) => map?.active))
</script>

<template>
    <Page title="Mover personagem" :back="route('user.character.profile', { name: character.Name })">
        <form @submit.prevent="submit">
            <Field label="Mapa" name="move" :error="form.errors.move">
                <select v-model="form.move">
                    <option v-for="[id, map] in options" :key="id" :value="id">{{ map.name }}</option>
                </select>
            </Field>
            <button :disabled="form.processing">Confirmar</button>
        </form>
    </Page>
</template>
