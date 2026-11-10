<script setup>
import { computed } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import Field from '../components/Field.vue'
import Page from '../components/Page.vue'
import { pingSchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'

const props = defineProps(['server'])

const page = usePage()
const app = computed(() => page.props.app)
const auth = computed(() => page.props.auth)
const account = computed(() => auth.value?.user)

const form = useForm({
    name: typeof page.props.old?.name === 'string' ? page.props.old.name : '',
})

function submit() {
    if (rejectInvalid(form, pingSchema)) return
    form.post(route('inertia.ping'))
}

const rows = computed(() => [
    { group: 'Aplicação', items: [['Nome', app.value?.name || props.server?.name], ['Season', props.server?.version || '—'], ['URL', app.value?.url]] },
    { group: 'Sessão', items: [['Conta', account.value ? account.value.name || account.value.id : 'visitante'], ['Admin', auth.value?.admin ? auth.value.admin.name || auth.value.admin.id : 'não']] },
])
</script>

<template>
    <Page title="Inertia" description="Esta página chega como props. Nas visitas seguintes o cliente pede JSON. As views .mucrm.php continuam no caminho de sempre.">
        <div class="grid gap-4 sm:grid-cols-2">
            <article v-for="block in rows" :key="block.group" class="rounded-2xl border border-zinc-800 bg-black/25 p-5">
                <p class="card-title">{{ block.group }}</p>
                <dl class="mt-3 space-y-2">
                    <div v-for="[label, value] in block.items" :key="label" class="flex justify-between gap-4 text-sm">
                        <dt class="text-zinc-500">{{ label }}</dt>
                        <dd class="break-all text-right text-zinc-100">{{ value }}</dd>
                    </div>
                </dl>
            </article>
        </div>

        <form class="max-w-xl space-y-4" @submit.prevent="submit">
            <Field label="Nome" name="name" :error="form.errors.name">
                <input id="name" v-model="form.name" autocomplete="off" />
            </Field>
            <button type="submit" :disabled="form.processing">{{ form.processing ? 'Enviando...' : 'Enviar' }}</button>
        </form>
    </Page>
</template>
