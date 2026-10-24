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
</script>

<template>
    <Page title="Inertia">
        <p class="text-sm text-zinc-400">
            Esta página chega como props. Nas visitas seguintes o cliente pede JSON.
            As views <code class="text-zinc-200">.mucrm.php</code> continuam no caminho de sempre.
        </p>

        <div class="grid gap-2 sm:grid-cols-2">
            <article class="class-card">
                <h2 class="mb-2 text-xs font-semibold uppercase tracking-wider text-white">Aplicação</h2>
                <p class="label">Nome</p>
                <p>{{ app?.name || props.server?.name }}</p>
                <p class="label mt-2">Season</p>
                <p>{{ props.server?.version || '—' }}</p>
                <p class="label mt-2">URL</p>
                <p class="break-all">{{ app?.url }}</p>
            </article>
            <article class="class-card">
                <h2 class="mb-2 text-xs font-semibold uppercase tracking-wider text-white">Sessão</h2>
                <p class="label">Conta</p>
                <p>{{ account ? account.name || account.id : 'visitante' }}</p>
                <p class="label mt-2">Admin</p>
                <p>{{ auth?.admin ? auth.admin.name || auth.admin.id : 'não' }}</p>
            </article>
        </div>

        <form class="space-y-3" @submit.prevent="submit">
            <Field label="Nome" name="name" :error="form.errors.name">
                <input id="name" v-model="form.name" autocomplete="off" />
            </Field>
            <button type="submit" :disabled="form.processing">
                {{ form.processing ? 'Enviando' : 'Enviar' }}
            </button>
        </form>
    </Page>
</template>
