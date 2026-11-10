<script setup>
import { computed, onMounted, watch } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import Field from '@theme/components/Field.vue'
import { donateSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

const props = defineProps(['payments', 'checkout'])

const page = usePage()
const form = useForm({ amount: '' })
const logged = computed(() => Boolean(page.props.auth?.user))

function redirect() {
    if (props.checkout) {
        window.location.href = props.checkout
    }
}

onMounted(redirect)
watch(() => props.checkout, redirect)

function submit() {
    if (rejectInvalid(form, donateSchema)) return
    form.post(route('plugin.donate.store'))
}
</script>

<template>
    <Page title="Doações">
        <template v-if="payments">
            <form v-if="logged" class="max-w-lg space-y-4 rounded border border-zinc-800 bg-zinc-900/50 p-6" @submit.prevent="submit">
                <Field label="Valor da Doação" name="amount" :error="form.errors.amount">
                    <input v-model="form.amount" type="number" min="5" step="0.01" placeholder="0,00" />
                </Field>
                <button type="submit" :disabled="form.processing">{{ form.processing ? 'Processando...' : 'Confirmar Doação' }}</button>
            </form>
            <p v-else class="rounded border border-yellow-800 bg-yellow-500/10 p-2 text-center text-sm font-semibold text-yellow-100">Você precisa estar logado para fazer uma doação</p>
        </template>
        <div class="grid gap-4 sm:grid-cols-2">
            <article class="rounded border border-zinc-800 bg-zinc-900 p-5">
                <h2 class="text-base font-semibold text-zinc-100">Destino da doação</h2>
                <p class="mt-3 text-sm leading-relaxed text-zinc-500">Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.</p>
            </article>
            <article class="rounded border border-zinc-800 bg-zinc-900 p-5">
                <h2 class="text-base font-semibold text-zinc-100">Vantagens VIP</h2>
                <p class="mt-3 text-sm leading-relaxed text-zinc-500">Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens cosméticos e pacotes de experiência.</p>
            </article>
        </div>
    </Page>
</template>
