<script setup>
import { computed, nextTick, ref, watch } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { KeyRound, LogIn, UserRound } from 'lucide-vue-next'
import Modal from '../Modal.vue'
import { loginSchema } from '../../lib/schemas'
import { rejectInvalid } from '../../lib/validate'
import { closeLogin, loginOpen } from '../../lib/login'

const page = usePage()
const first = ref(null)

const form = useForm({ username: '', upassword: '' })

const usernameError = computed(() => form.errors.username || page.props.errors?.username)
const passwordError = computed(() => form.errors.upassword || page.props.errors?.upassword)

/* Login recusado pelo servidor: reabre o modal com o erro. */
watch(() => page.props.errors?.username || page.props.errors?.upassword, (value) => {
    if (value && !page.props.shell?.account) {
        loginOpen.value = true
    }
})

watch(loginOpen, (value) => {
    if (value) {
        nextTick(() => first.value?.focus())
    }
})

function submit() {
    if (rejectInvalid(form, loginSchema)) {
        return
    }

    form.post(route('user.auth'), {
        onSuccess: () => {
            form.reset()
            closeLogin()
        },
    })
}

const field = 'w-full rounded-xl border border-zinc-800 bg-black/40 py-3 pl-11 pr-4 text-sm text-white placeholder:text-zinc-600'
</script>

<template>
    <Modal :open="loginOpen" title="Acessar conta" :close-on-navigate="false" @close="closeLogin">
        <form class="space-y-4 p-6" @submit.prevent="submit">
            <label class="block space-y-1.5">
                <span class="label">Login</span>
                <span class="relative block">
                    <UserRound :size="18" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500" />
                    <input ref="first" v-model="form.username" name="username" autocomplete="username" placeholder="Digite seu login" :class="field" />
                </span>
                <span v-if="usernameError" class="block text-xs text-blood-300">{{ usernameError }}</span>
            </label>

            <label class="block space-y-1.5">
                <span class="flex items-center justify-between">
                    <span class="label">Senha</span>
                    <Link :href="route('recover.password')" class="text-xs text-zinc-400 hover:text-blue-400">Esqueci a senha</Link>
                </span>
                <span class="relative block">
                    <KeyRound :size="18" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500" />
                    <input v-model="form.upassword" name="upassword" type="password" autocomplete="current-password" placeholder="••••••••" :class="field" />
                </span>
                <span v-if="passwordError" class="block text-xs text-blood-300">{{ passwordError }}</span>
            </label>

            <button type="submit" class="btn-primary w-full py-3.5" :disabled="form.processing">
                <LogIn :size="16" />
                Entrar
            </button>

            <p class="border-t border-zinc-800 pt-4 text-center text-sm text-zinc-400">
                Ainda não tem conta?
                <Link :href="route('register')" class="font-semibold text-blue-400 hover:text-blue-300">Criar conta grátis</Link>
            </p>
        </form>
    </Modal>
</template>
