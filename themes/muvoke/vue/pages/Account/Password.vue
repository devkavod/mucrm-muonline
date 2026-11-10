<script>
import AccountLayout from '../../layouts/Account.vue'

export default { layout: AccountLayout }
</script>

<script setup>
import { ref } from 'vue'
import { useForm } from '@inertiajs/vue3'
import { Eye, EyeOff } from 'lucide-vue-next'
import Field from '../../components/Field.vue'
import Page from '../../components/Page.vue'
import { passwordSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'

const form = useForm({ old_password: '', password: '' })
const reveal = ref(false)

function submit() {
    if (rejectInvalid(form, passwordSchema)) return
    form.post(route('user.password.update'), {
        onFinish: () => form.reset(),
    })
}
</script>

<template>
    <Page title="Alterar senha" description="A nova senha vale para o site e para o jogo." :crumbs="[{ label: 'Painel', href: route('user.panel') }]">
        <form class="max-w-xl space-y-4" novalidate @submit.prevent="submit">
            <Field label="Senha atual" name="old_password" :error="form.errors.old_password">
                <input v-model="form.old_password" :type="reveal ? 'text' : 'password'" autocomplete="current-password" placeholder="••••••••" />
            </Field>
            <Field label="Nova senha" name="password" :error="form.errors.password" hint="Até 10 caracteres, apenas letras e números.">
                <input v-model="form.password" :type="reveal ? 'text' : 'password'" maxlength="10" autocomplete="new-password" placeholder="••••••••" />
                <template #suffix>
                    <button
                        type="button"
                        :aria-label="reveal ? 'Ocultar senhas' : 'Mostrar senhas'"
                        class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 transition-colors hover:bg-zinc-800 hover:text-zinc-200"
                        @click.prevent="reveal = !reveal"
                    >
                        <EyeOff v-if="reveal" :size="17" />
                        <Eye v-else :size="17" />
                    </button>
                </template>
            </Field>
            <div class="pt-2">
                <button type="submit" :disabled="form.processing">{{ form.processing ? 'Salvando...' : 'Salvar senha' }}</button>
            </div>
        </form>
    </Page>
</template>
