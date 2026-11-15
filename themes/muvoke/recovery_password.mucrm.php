<?php /* Recovery.vue */ ?>
<div class="mx-auto w-full max-w-lg">
    <section class="card relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(255,120,28,0.16),transparent_55%)]"></div>
        <div class="relative p-8 sm:p-10">
            <p class="eyebrow text-center">Conta</p>
            <h1 class="display mt-3 text-center text-3xl sm:text-4xl">Recuperar <span class="text-gold">senha</span></h1>
            <p class="mx-auto mt-3 max-w-sm text-center text-sm text-zinc-400">
                Informe o e-mail da sua conta. Enviaremos as instruções para criar uma nova senha.
            </p>

            <form action="<?= e(to('recover.password.send')) ?>" method="POST" class="mt-8 space-y-4" x-data="{ busy: false }" @submit="busy = true">
                <?= csrf() ?>

                <?= view('_components.web.input', ['label' => 'E-mail', 'model' => 'email', 'type' => 'email', 'placeholder' => 'voce@email.com', 'autocomplete' => 'email']) ?>

                <button type="submit" class="btn-primary btn-lg w-full" :disabled="busy">
                    <span x-text="busy ? 'Enviando...' : 'Enviar instruções'">Enviar instruções</span>
                </button>
            </form>

            <p class="mt-6 border-t border-zinc-800 pt-5 text-center text-sm text-zinc-400">
                Lembrou a senha?
                <button type="button" class="font-semibold text-blue-400 hover:text-blue-300" @click="$store.login.show()">Entrar</button>
            </p>
        </div>
    </section>
</div>
