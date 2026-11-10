<script>
import AccountLayout from '@theme/layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { computed } from 'vue'
import { useForm } from '@inertiajs/vue3'
import Page from '@theme/components/Page.vue'
import Field from '@theme/components/Field.vue'
import { money } from '@theme/lib/list'
import { exchangeSchema } from '@theme/lib/schemas'
import { rejectInvalid } from '@theme/lib/validate'

const props = defineProps(['info', 'discount', 'receive'])

const form = useForm({ quantity: '' })

/** Prévia: o backend multiplica as duas cotas pela quantidade de trocas. */
const preview = computed(() => {
    const quantity = Number(form.quantity)

    if (!quantity || quantity < 0 || !Number.isFinite(quantity)) {
        return null
    }

    return {
        give: Number(props.info?.quantity_remove || 0) * quantity,
        get: Number(props.info?.quantity_receive || 0) * quantity,
    }
})

function submit() {
    if (rejectInvalid(form, exchangeSchema)) return
    form.post(route('plugins.coin.trade'))
}
</script>

<template>
    <Page title="Troca de moedas" description="Converta seu saldo de uma moeda para outra." :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <div class="grid max-w-3xl items-center gap-3 sm:grid-cols-[1fr_auto_1fr]">
            <div class="rounded-2xl border border-zinc-800 bg-black/30 px-5 py-4 text-center">
                <p class="text-xs text-zinc-500">A cada</p>
                <p class="mt-1 font-display text-2xl font-extrabold text-white">{{ money(info?.quantity_remove) }}</p>
                <p class="text-sm text-zinc-400">{{ discount?.name }}</p>
            </div>
            <span class="text-center font-display text-xl font-black text-blue-400">→</span>
            <div class="rounded-2xl border border-blue-500/40 bg-blue-950/50 px-5 py-4 text-center">
                <p class="text-xs text-zinc-400">Você recebe</p>
                <p class="mt-1 font-display text-2xl font-extrabold text-blue-300">{{ money(info?.quantity_receive) }}</p>
                <p class="text-sm text-zinc-300">{{ receive?.name }}</p>
            </div>
        </div>

        <form class="max-w-md space-y-4" novalidate @submit.prevent="submit">
            <Field label="Quantidade de trocas" name="quantity" :error="form.errors.quantity" :hint="preview ? `Você entrega ${money(preview.give)} ${discount?.name || ''} e recebe ${money(preview.get)} ${receive?.name || ''}.` : 'Cada troca usa a cotação acima.'">
                <input v-model="form.quantity" inputmode="numeric" placeholder="0" />
            </Field>
            <button type="submit" :disabled="form.processing">{{ form.processing ? 'Trocando...' : 'Confirmar troca' }}</button>
        </form>
    </Page>
</template>
