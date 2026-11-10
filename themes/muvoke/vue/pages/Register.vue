<script setup>
import { computed, ref } from 'vue'
import { Link, useForm, usePage } from '@inertiajs/vue3'
import { src, theme_src } from '@mucrm/asset'
import { AtSign, Check, Download, Eye, EyeOff, Fingerprint, Gamepad2, Lock, LockKeyhole, LogIn, Mail, UserPlus, UserRound } from 'lucide-vue-next'
import Field from '../components/Field.vue'
import { registerSchema } from '../lib/schemas'
import { rejectInvalid } from '../lib/validate'
import { openLogin } from '../lib/login'

const page = usePage()
const previous = page.props.old && typeof page.props.old === 'object' ? page.props.old : {}

const form = useForm({
    name: typeof previous.name === 'string' ? previous.name : '',
    account: typeof previous.account === 'string' ? previous.account : '',
    email: typeof previous.email === 'string' ? previous.email : '',
    password: '',
    password_confirmation: '',
    personal_id: typeof previous.personal_id === 'string' ? previous.personal_id : '',
})

const reveal = ref(false)
const matches = computed(() => form.password.length >= 6 && form.password === form.password_confirmation)

const server = computed(() => page.props.shell?.server || {})
const name = computed(() => server.value.name || page.props.app?.name || 'MUCRM')
const logo = src('images/logo.png')
const banner = theme_src('images/banner.jpg')

const facts = computed(() => [
    { label: 'Versão', value: server.value.version },
    { label: 'Experiência', value: server.value.experience },
    { label: 'Level máx.', value: server.value.max_level },
    { label: 'Reset', value: String(server.value.type_reset || '').trim() },
].filter((row) => row.value))

const steps = [
    { icon: UserPlus, title: 'Crie sua conta', text: 'Preencha o formulário ao lado.' },
    { icon: Download, title: 'Baixe o jogo', text: 'Instale o cliente oficial.' },
    { icon: Gamepad2, title: 'Entre no servidor', text: 'Use a conta e a senha criadas.' },
]

function digitsOnly(event) {
    form.personal_id = event.target.value.replace(/\D/g, '').slice(0, 7)
}

function submit() {
    if (rejectInvalid(form, registerSchema)) {
        return
    }

    form.post(route('register.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    })
}
</script>

<template>
    <div class="mx-auto grid overflow-hidden rounded-2xl border border-zinc-800 bg-panel shadow-[0_40px_80px_-30px_rgba(0,0,0,0.9)] lg:grid-cols-[0.9fr_1.1fr]">
        <aside class="relative flex flex-col overflow-hidden border-b border-zinc-800 p-8 sm:p-10 lg:border-b-0 lg:border-r">
            <div class="absolute inset-0 bg-cover bg-center opacity-35" :style="{ backgroundImage: `url('${banner}')` }" />
            <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(11,9,7,0.55)_0%,rgba(11,9,7,0.92)_60%,var(--color-panel)_100%)]" />
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_10%,rgba(245,158,11,0.18),transparent_50%)]" />

            <div class="relative">
                <img v-if="logo" :src="logo" :alt="name" class="h-16 w-auto" />
                <p class="eyebrow mt-8">Bem-vindo a {{ name }}</p>
                <h1 class="display mt-3 text-4xl sm:text-5xl">Crie sua conta <span class="text-gold">grátis</span></h1>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-zinc-300">
                    Uma conta dá acesso ao jogo, ao painel do site e a todos os sistemas do servidor.
                </p>

                <dl v-if="facts.length" class="mt-7 grid grid-cols-2 gap-2.5">
                    <div v-for="fact in facts" :key="fact.label" class="rounded-xl border border-white/10 bg-black/40 px-4 py-3 backdrop-blur-sm">
                        <dt class="text-[11px] text-zinc-400">{{ fact.label }}</dt>
                        <dd class="mt-0.5 truncate font-display text-base font-extrabold text-white">{{ fact.value }}</dd>
                    </div>
                </dl>
            </div>

            <ol class="relative mt-8 space-y-4 lg:mt-auto lg:pt-10">
                <li v-for="(step, index) in steps" :key="step.title" class="flex items-center gap-4">
                    <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-blue-500/30 bg-blue-950/50 text-blue-400">
                        <component :is="step.icon" :size="19" />
                        <span class="absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-blue-400 font-display text-[10px] font-extrabold text-[#2b1700]">{{ index + 1 }}</span>
                    </span>
                    <span>
                        <span class="block font-display text-sm font-extrabold uppercase text-white">{{ step.title }}</span>
                        <span class="block text-xs text-zinc-400">{{ step.text }}</span>
                    </span>
                </li>
            </ol>
        </aside>

        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="font-display text-2xl font-extrabold uppercase text-white">Cadastro</h2>
                    <p class="mt-1 text-sm text-zinc-400">Leva menos de um minuto.</p>
                </div>
                <p class="text-sm text-zinc-400">
                    Já tem conta?
                    <button type="button" class="font-semibold text-blue-400 hover:text-blue-300" @click="openLogin">Entrar</button>
                </p>
            </div>

            <form class="mt-8 space-y-6" novalidate @submit.prevent="submit">
                <fieldset class="space-y-4">
                    <legend class="mb-4 flex w-full items-center gap-3 font-display text-[11px] font-extrabold uppercase tracking-[0.12em] text-blue-400">
                        Dados da conta
                        <span class="h-px flex-1 bg-zinc-800" />
                    </legend>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <Field label="Nome" name="name" :icon="UserRound" :error="form.errors.name" hint="Apenas letras, de 2 a 10.">
                            <input v-model="form.name" maxlength="10" autocomplete="given-name" placeholder="Seu nome" />
                        </Field>
                        <Field label="Conta" name="account" :icon="AtSign" :error="form.errors.account" hint="4 a 10 letras e números. É o seu login.">
                            <input v-model="form.account" maxlength="10" autocomplete="username" autocapitalize="off" spellcheck="false" placeholder="Login da conta" />
                        </Field>
                    </div>

                    <Field label="Email" name="email" :icon="Mail" :error="form.errors.email" hint="Usado para recuperar a senha.">
                        <input v-model="form.email" type="email" maxlength="200" autocomplete="email" placeholder="voce@email.com" />
                    </Field>
                </fieldset>

                <fieldset class="space-y-4">
                    <legend class="mb-4 flex w-full items-center gap-3 font-display text-[11px] font-extrabold uppercase tracking-[0.12em] text-blue-400">
                        Segurança
                        <span class="h-px flex-1 bg-zinc-800" />
                    </legend>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <Field label="Senha" name="password" :icon="Lock" :error="form.errors.password" hint="De 6 a 10 caracteres.">
                            <input v-model="form.password" :type="reveal ? 'text' : 'password'" maxlength="10" autocomplete="new-password" placeholder="••••••••" />
                            <template #suffix>
                                <button
                                    type="button"
                                    :aria-label="reveal ? 'Ocultar senha' : 'Mostrar senha'"
                                    class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 transition-colors hover:bg-zinc-800 hover:text-zinc-200"
                                    @click.prevent="reveal = !reveal"
                                >
                                    <EyeOff v-if="reveal" :size="17" />
                                    <Eye v-else :size="17" />
                                </button>
                            </template>
                        </Field>

                        <Field
                            label="Confirme a senha"
                            name="password_confirmation"
                            :icon="LockKeyhole"
                            :error="form.errors.password_confirmation"
                            :hint="matches ? 'As senhas conferem.' : 'Repita a mesma senha.'"
                        >
                            <input v-model="form.password_confirmation" :type="reveal ? 'text' : 'password'" maxlength="10" autocomplete="new-password" placeholder="••••••••" />
                            <template v-if="matches" #suffix>
                                <span class="flex h-8 w-8 items-center justify-center text-emerald-400"><Check :size="18" /></span>
                            </template>
                        </Field>
                    </div>

                    <Field label="Personal ID" name="personal_id" :icon="Fingerprint" :error="form.errors.personal_id" hint="7 números. Guarde-o: ele é pedido em ações de segurança da conta.">
                        <input :value="form.personal_id" inputmode="numeric" maxlength="7" autocomplete="off" placeholder="0000000" @input="digitsOnly" />
                    </Field>
                </fieldset>

                <button type="submit" class="btn-primary w-full py-4 text-sm" :disabled="form.processing">
                    <UserPlus :size="17" />
                    {{ form.processing ? 'Criando conta...' : 'Criar minha conta' }}
                </button>

                <div class="flex flex-col items-center justify-between gap-3 border-t border-zinc-800 pt-5 text-sm sm:flex-row">
                    <Link :href="route('recover.password')" class="text-zinc-400 hover:text-blue-400">Esqueceu a senha?</Link>
                    <button type="button" class="btn-ghost btn-sm" @click="openLogin">
                        <LogIn :size="15" />
                        Já tenho conta
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>
