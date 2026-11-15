<?php
$usernameError = error('username');
$passwordError = error('upassword');
/* Login recusado pelo servidor reabre o modal (exceto em páginas com formulário próprio de username/senha). */
$ownForm = to('register')->is_route() || to('recover.password')->is_route();
$reopen  = ($usernameError !== '' || $passwordError !== '') && !$ownForm;
if ($ownForm) {
    $usernameError = $passwordError = '';
}
?>
<div x-data x-cloak x-show="$store.login.open" x-transition.opacity.duration.200ms
    @keydown.escape.window="$store.login.open && $store.login.hide()"
    <?= $reopen ? 'x-init="$nextTick(() => $store.login.show())"' : '' ?>
    @click.self="$store.login.hide()"
    class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
    <div class="relative max-h-[90vh] w-full max-w-md overflow-y-auto rounded-2xl border border-zinc-800 bg-panel shadow-[0_40px_80px_-20px_rgba(0,0,0,0.95)]" role="dialog" aria-modal="true">
        <div class="flex items-center justify-between gap-4 border-b border-zinc-800 bg-gradient-to-r from-blue-950/60 to-transparent px-6 py-4">
            <h2 class="font-display text-base font-extrabold uppercase text-white">Acessar conta</h2>
            <button type="button" aria-label="Fechar" @click="$store.login.hide()"
                class="flex h-8 w-8 items-center justify-center rounded-full text-zinc-400 transition-colors hover:bg-zinc-800 hover:text-white">
                <i data-lucide="x" class="h-[18px] w-[18px]"></i>
            </button>
        </div>

        <form action="<?= e(to('user.auth')) ?>" method="POST" class="space-y-4 p-6" x-data="{ busy: false }" @submit="busy = true">
            <?= csrf() ?>

            <label class="block space-y-1.5">
                <span class="label">Login</span>
                <input id="login-username" name="username" value="<?= e(old('username')) ?>" autocomplete="username" placeholder="Digite seu login" class="input" />
                <?php if ($usernameError): ?><span class="block text-xs text-blood-300"><?= e($usernameError) ?></span><?php endif; ?>
            </label>

            <label class="block space-y-1.5">
                <span class="flex items-center justify-between">
                    <span class="label">Senha</span>
                    <a href="<?= e(to('recover.password')) ?>" class="text-xs text-zinc-400 hover:text-blue-400">Esqueci a senha</a>
                </span>
                <input name="upassword" type="password" autocomplete="current-password" placeholder="••••••••" class="input" />
                <?php if ($passwordError): ?><span class="block text-xs text-blood-300"><?= e($passwordError) ?></span><?php endif; ?>
            </label>

            <button type="submit" class="btn-primary w-full py-3.5" :disabled="busy">
                <span x-text="busy ? 'Entrando...' : 'Entrar'">Entrar</span>
            </button>

            <p class="border-t border-zinc-800 pt-4 text-center text-sm text-zinc-400">
                Ainda não tem conta?
                <a href="<?= e(to('register')) ?>" class="font-semibold text-blue-400 hover:text-blue-300">Criar conta grátis</a>
            </p>
        </form>
    </div>
</div>
