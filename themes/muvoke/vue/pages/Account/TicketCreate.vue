<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { useForm } from '@inertiajs/vue3'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { ticketSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const departments = [
    ['financial', 'Financeiro & Compras'],
    ['technical', 'Problemas Técnicos & Erros'],
    ['bugs', 'Reportar Bugs'],
    ['complaints', 'Denúncias & Revisão de Ban'],
]

const form = useForm({ subject: '', department: '', message: '', file: null })

function submit() {
    if (rejectInvalid(form, ticketSchema)) {
        return
    }

    form.post(route('user.tickets.store'), { forceFormData: true })
}
</script>

<template>
    <Page
        title="Abrir chamado"
        description="Descreva o problema com detalhes para a equipe resolver mais rápido."
        :crumbs="[{ label: 'Painel', href: route('user.panel') }, { label: 'Suporte', href: route('user.tickets.index') }]"
    >
        <form class="max-w-3xl space-y-5" novalidate @submit.prevent="submit">
            <div>
                <p class="label mb-2">Departamento</p>
                <div class="grid gap-2.5 sm:grid-cols-2">
                    <label
                        v-for="[value, label] in departments"
                        :key="value"
                        :class="[
                            'cursor-pointer rounded-xl border px-4 py-3 text-sm font-semibold transition-colors',
                            form.department === value ? 'border-blue-400/70 bg-blue-950/60 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600',
                        ]"
                    >
                        {{ label }}
                        <input v-model="form.department" type="radio" name="department" :value="value" class="sr-only" />
                    </label>
                </div>
                <p v-if="form.errors.department" class="mt-1.5 text-xs text-blood-300">{{ form.errors.department }}</p>
            </div>

            <Field label="Assunto" name="subject" :error="form.errors.subject">
                <input v-model="form.subject" placeholder="Ex.: Não recebi meus Golds" />
            </Field>

            <Field label="Mensagem" name="message" :error="form.errors.message">
                <textarea v-model="form.message" rows="6" placeholder="Conte o que aconteceu, quando e com qual personagem." />
            </Field>

            <div>
                <p class="label mb-2">Anexo <span class="normal-case text-zinc-600">(opcional)</span></p>
                <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-dashed border-zinc-700 px-4 py-3 transition-colors hover:border-blue-500/60">
                    <span class="truncate text-sm text-zinc-300">{{ form.file ? form.file.name : 'Escolher imagem (PNG, JPG, GIF ou WEBP)' }}</span>
                    <span class="btn-soft btn-sm shrink-0">Procurar</span>
                    <input type="file" class="sr-only" accept="image/png,image/jpeg,image/gif,image/webp" @change="form.file = $event.target.files?.[0] ?? null" />
                </label>
                <p v-if="form.errors.file" class="mt-1.5 text-xs text-blood-300">{{ form.errors.file }}</p>
            </div>

            <div class="pt-1">
                <button type="submit" :disabled="form.processing">{{ form.processing ? 'Enviando...' : 'Enviar chamado' }}</button>
            </div>
        </form>
    </Page>
</template>
