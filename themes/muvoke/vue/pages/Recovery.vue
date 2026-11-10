<script setup>
import { useForm, usePage } from '@inertiajs/vue3'
import Field from '../components/Field.vue'
import { recoverySchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'
import { openLogin } from '../lib/login'

const { old } = usePage().props
const previous = old && typeof old === 'object' ? old : {}

const form = useForm({
    email: typeof previous.email === 'string' ? previous.email : '',
})

function submit() {
    if (rejectInvalid(form, recoverySchema)) return
    form.post(route('recover.password.send'))
}
</script>

<template>
    <div class="mx-auto w-full max-w-lg">
        <section class="card relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(255,120,28,0.16),transparent_55%)]" />
            <div class="relative p-8 sm:p-10">
                <p class="eyebrow text-center">Conta</p>
                <h1 class="display mt-3 text-center text-3xl sm:text-4xl">Recuperar <span class="text-gold">senha</span></h1>
                <p class="mx-auto mt-3 max-w-sm text-center text-sm text-zinc-400">
                    Informe o e-mail da sua conta. Enviaremos as instruções para criar uma nova senha.
                </p>

                <form class="mt-8 space-y-4" novalidate @submit.prevent="submit">
                    <Field label="E-mail" name="email" :error="form.errors.email">
                        <input v-model="form.email" type="email" autocomplete="email" placeholder="voce@email.com" />
                    </Field>
                    <button type="submit" class="btn-primary btn-lg w-full" :disabled="form.processing">
                        {{ form.processing ? 'Enviando...' : 'Enviar instruções' }}
                    </button>
                </form>

                <p class="mt-6 border-t border-zinc-800 pt-5 text-center text-sm text-zinc-400">
                    Lembrou a senha?
                    <button type="button" class="font-semibold text-blue-400 hover:text-blue-300" @click="openLogin">Entrar</button>
                </p>
            </div>
        </section>
    </div>
</template>
