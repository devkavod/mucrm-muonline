<?php
/* Register.vue — cadastro em duas colunas: painel de boas-vindas + formulário. */
require_once base_path('themes/muvoke/_helpers.php');

$server = muvoke_server();
$name   = $server['name'];
$logo   = src('images/logo.png');
$banner = theme_src('images/banner-register.jpg');

$facts = array_values(array_filter([
    ['label' => 'Versão', 'value' => $server['version']],
    ['label' => 'Experiência', 'value' => $server['experience']],
    ['label' => 'Level máx.', 'value' => $server['max_level']],
    ['label' => 'Reset', 'value' => $server['type_reset']],
], static fn($row) => $row['value'] !== ''));

$steps = [
    ['title' => 'Crie sua conta', 'text' => 'Preencha o formulário ao lado.'],
    ['title' => 'Baixe o jogo', 'text' => 'Instale o cliente oficial.'],
    ['title' => 'Entre no servidor', 'text' => 'Use a conta e a senha criadas.'],
];

$legend = 'mb-4 flex w-full items-center gap-3 font-display text-[11px] font-extrabold uppercase tracking-[0.12em] text-blue-400';

$reveal = '<button type="button" :aria-label="reveal ? \'Ocultar senha\' : \'Mostrar senha\'" @click.prevent="reveal = !reveal"'
    . ' class="flex h-8 w-8 items-center justify-center rounded-lg text-zinc-500 transition-colors hover:bg-zinc-800 hover:text-zinc-200">'
    . '<span x-show="reveal" x-cloak><i data-lucide="eye-off" class="h-[17px] w-[17px]"></i></span>'
    . '<span x-show="!reveal"><i data-lucide="eye" class="h-[17px] w-[17px]"></i></span></button>';

$check = '<span x-show="matches" x-cloak class="flex h-8 w-8 items-center justify-center text-emerald-400"><i data-lucide="check" class="h-[18px] w-[18px]"></i></span>';
?>
<div class="mx-auto grid overflow-hidden rounded-2xl border border-zinc-800 bg-panel shadow-[0_40px_80px_-30px_rgba(0,0,0,0.9)] lg:grid-cols-[0.9fr_1.1fr]">
    <aside class="relative flex flex-col overflow-hidden border-b border-zinc-800 p-8 sm:p-10 lg:border-b-0 lg:border-r">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('<?= e($banner) ?>')"></div>
        <div class="absolute inset-0 opacity-15 bg-[linear-gradient(180deg,rgba(11,9,7,0.55)_0%,rgba(11,9,7,0.92)_60%,var(--color-panel)_100%)]"></div>
        <div class="absolute inset-0 opacity-15 bg-[radial-gradient(circle_at_20%_10%,rgba(255,120,28,0.18),transparent_50%)]"></div>

        <div class="relative">
            <?php if ($logo): ?><img src="<?= e($logo) ?>" alt="<?= e($name) ?>" class="h-16 w-auto" /><?php endif; ?>
            <p class="eyebrow mt-8">Bem-vindo a <?= e($name) ?></p>
            <h1 class="display mt-3 text-4xl sm:text-5xl">Crie sua conta <span class="text-gold">grátis</span></h1>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-zinc-300">
                Uma conta dá acesso ao jogo, ao painel do site e a todos os sistemas do servidor.
            </p>

            <?php if ($facts): ?>
                <dl class="mt-7 grid grid-cols-2 gap-2.5">
                    <?php foreach ($facts as $fact): ?>
                        <div class="rounded-xl border border-white/10 bg-black/40 px-4 py-3 backdrop-blur-sm">
                            <dt class="text-[11px] text-zinc-400"><?= e($fact['label']) ?></dt>
                            <dd class="mt-0.5 truncate font-display text-base font-extrabold text-white"><?= e($fact['value']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            <?php endif; ?>
        </div>

        <ol class="relative mt-8 space-y-4 lg:mt-auto lg:pt-10">
            <?php foreach ($steps as $index => $step): ?>
                <li class="flex items-center gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-blue-500/40 bg-blue-950/60 font-display text-base font-black text-blue-300"><?= e($index + 1) ?></span>
                    <span>
                        <span class="block font-display text-sm font-extrabold uppercase text-white"><?= e($step['title']) ?></span>
                        <span class="block text-xs text-zinc-400"><?= e($step['text']) ?></span>
                    </span>
                </li>
            <?php endforeach; ?>
        </ol>
    </aside>

    <div class="p-6 sm:p-10">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="font-display text-2xl font-extrabold uppercase text-white">Cadastro</h2>
                <p class="mt-1 text-sm text-zinc-400">Leva menos de um minuto.</p>
            </div>
        </div>

        <form action="<?= e(to('register.store')) ?>" method="POST" class="mt-8 space-y-6"
            x-data="{ reveal: false, pass: '', confirm: '', pid: '<?= e(preg_replace('/\D/', '', (string) old('personal_id'))) ?>', busy: false,
                get matches() { return this.pass.length >= 6 && this.pass === this.confirm } }"
            @submit="busy = true">
            <?= csrf() ?>

            <fieldset class="space-y-4">
                <legend class="<?= $legend ?>">
                    Dados da conta
                    <span class="h-px flex-1 bg-zinc-800"></span>
                </legend>

                <div class="grid gap-4 sm:grid-cols-2">
                    <?= view('_components.web.input', ['label' => 'Nome', 'model' => 'name', 'hint' => 'Apenas letras, de 2 a 10.', 'placeholder' => 'Seu nome', 'autocomplete' => 'given-name', 'attrs' => 'maxlength="10"']) ?>
                    <?= view('_components.web.input', ['label' => 'Conta', 'model' => 'account', 'hint' => '4 a 10 letras e números. É o seu login.', 'placeholder' => 'Login da conta', 'autocomplete' => 'username', 'attrs' => 'maxlength="10" autocapitalize="off" spellcheck="false"']) ?>
                </div>

                <?= view('_components.web.input', ['label' => 'Email', 'model' => 'email', 'type' => 'email', 'hint' => 'Usado para recuperar a senha.', 'placeholder' => 'voce@email.com', 'autocomplete' => 'email', 'attrs' => 'maxlength="200"']) ?>
            </fieldset>

            <fieldset class="space-y-4">
                <legend class="<?= $legend ?>">
                    Segurança
                    <span class="h-px flex-1 bg-zinc-800"></span>
                </legend>

                <div class="grid gap-4 sm:grid-cols-2">
                    <?= view('_components.web.field-start', ['label' => 'Senha', 'name' => 'password', 'suffix' => true]) ?>
                    <input name="password" :type="reveal ? 'text' : 'password'" x-model="pass" maxlength="10" autocomplete="new-password" placeholder="••••••••" />
                    <?= view('_components.web.field-end', ['name' => 'password', 'hint' => 'De 6 a 10 caracteres.', 'suffix' => $reveal]) ?>

                    <?= view('_components.web.field-start', ['label' => 'Confirme a senha', 'name' => 'password_confirmation', 'suffix' => true]) ?>
                    <input name="password_confirmation" :type="reveal ? 'text' : 'password'" x-model="confirm" maxlength="10" autocomplete="new-password" placeholder="••••••••" />
                    <?= view('_components.web.field-end', ['name' => 'password_confirmation', 'hint' => 'Repita a mesma senha.', 'suffix' => $check]) ?>
                </div>

                <?= view('_components.web.field-start', ['label' => 'Personal ID', 'name' => 'personal_id']) ?>
                <input name="personal_id" x-model="pid" @input="pid = pid.replace(/\D/g, '').slice(0, 7)" inputmode="numeric" maxlength="7" autocomplete="off" placeholder="0000000" />
                <?= view('_components.web.field-end', ['name' => 'personal_id', 'hint' => '7 números. Guarde-o: ele é pedido em ações de segurança da conta.']) ?>
            </fieldset>

            <button type="submit" class="btn-primary btn-lg w-full" :disabled="busy">
                <span x-text="busy ? 'Criando conta...' : 'Criar minha conta'">Criar minha conta</span>
            </button>

            <div class="flex flex-col items-center justify-between gap-3 border-t border-zinc-800 pt-5 text-sm sm:flex-row">
                <a href="<?= e(to('recover.password')) ?>" class="text-zinc-400 hover:text-blue-400">Esqueceu a senha?</a>
                <button type="button" class="btn-ghost btn-sm" @click="$store.login.show()">Já tenho conta</button>
            </div>
        </form>
    </div>
</div>
