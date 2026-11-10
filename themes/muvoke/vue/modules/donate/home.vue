<script setup>
import { computed, onMounted, watch } from 'vue'
import { useForm, usePage } from '@inertiajs/vue3'
import PageHeader from '@theme/components/PageHeader.vue'
import Field from '@theme/components/Field.vue'
import { donateSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'
import { openLogin } from '@theme/lib/login'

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
    <PageHeader eyebrow="Apoie o servidor" title="Doações e" gold="VIP" subtitle="Sua contribuição mantém o servidor no ar e libera vantagens na sua conta." />

    <section class="grid items-start gap-5 lg:grid-cols-[1fr_1fr]">
        <div class="card overflow-hidden">
            <div class="card-head"><h2 class="card-title">Fazer uma doação</h2></div>
            <div class="p-5 sm:p-6">
                <template v-if="payments">
                    <form v-if="logged" class="space-y-4" novalidate @submit.prevent="submit">
                        <Field label="Valor (R$)" name="amount" :error="form.errors.amount" hint="Valor mínimo de R$ 5,00. Você será levado ao pagamento.">
                            <input v-model="form.amount" type="number" min="5" step="0.01" inputmode="decimal" placeholder="0,00" />
                        </Field>
                        <button type="submit" class="btn-primary btn-lg w-full" :disabled="form.processing">{{ form.processing ? 'Processando...' : 'Continuar para o pagamento' }}</button>
                    </form>
                    <div v-else class="empty py-8">
                        <p>Entre na sua conta para fazer uma doação.</p>
                        <button type="button" class="btn-primary btn-sm mt-4" @click="openLogin">Entrar</button>
                    </div>
                </template>
                <p v-else class="empty py-8">As doações estão indisponíveis no momento.</p>
            </div>
        </div>

        <div class="grid gap-5">
            <article class="card p-6">
                <h2 class="card-title">Destino da doação</h2>
                <p class="mt-3 text-sm leading-relaxed text-zinc-400">Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.</p>
            </article>
            <article class="card p-6">
                <h2 class="card-title">Vantagens VIP</h2>
                <p class="mt-3 text-sm leading-relaxed text-zinc-400">Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens cosméticos e pacotes de experiência.</p>
            </article>
        </div>
    </section>
</template>
