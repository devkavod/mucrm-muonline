<div class="w-full max-w-md mx-auto">
    <header class="relative flex justify-center items-center h-[300px] pointer-events-none">
        <img
            src="<?= e(src('images/logo.png')) ?>"
            title="<?= e(config('app.server.name')) ?>"
            class="h-40 drop-shadow-[0_20px_50px_rgba(0,0,0,0.8)] transform hover:scale-105 transition-transform duration-700 pointer-events-auto"
        />
    </header>

    <div class="bg-zinc-900/40 border border-zinc-800/50 p-8 rounded-2xl backdrop-blur-sm">
        <div class="mb-8 text-center">
            <h1 class="text-zinc-100 text-xl font-semibold">Acesse sua conta</h1>
            <p class="text-zinc-500 text-xs mt-1">Insira suas credenciais para gerenciar o servidor</p>
        </div>

        <form action="<?= e(to('admin.auth.login')) ?>" class="space-y-5" method="POST">
            <?= csrf() ?>

            <div class="space-y-1.5">
                <label for="account" class="text-xs text-zinc-400 ml-1 font-semibold">Login</label>
                <input
                    type="text"
                    name="account"
                    id="account"
                    value="<?= e(old('account')) ?>"
                    placeholder="Digite sua conta"
                    autocomplete="off"
                    class="w-full bg-zinc-950 border border-zinc-800 outline-none rounded-xl px-4 py-3 text-sm text-zinc-200 placeholder:text-zinc-700 focus:outline-none focus:border-zinc-500/50 focus:ring-1 focus:ring-zinc-500/50 transition-all duration-300"
                />
                <span class="text-xs text-red-500"><?= e(error('account')) ?></span>
            </div>

            <div class="space-y-1.5">
                <label for="password" class="text-xs text-zinc-400 ml-1 font-semibold">Senha</label>
                <input
                    type="password"
                    name="password"
                    id="password"
                    value="<?= e(old('password')) ?>"
                    placeholder="••••••••"
                    autocomplete="off"
                    class="w-full bg-zinc-950 border border-zinc-800 outline-none rounded-xl px-4 py-3 text-sm text-zinc-200 placeholder:text-zinc-700 focus:outline-none focus:border-zinc-500/50 focus:ring-1 focus:ring-zinc-500/50 transition-all duration-300"
                />
                <span class="text-xs text-red-500"><?= e(error('password')) ?></span>
            </div>

            <div class="pt-4"><?= view('panels.admin.components.button-submit', [ 'title' => 'Entrar no Painel']) ?></div>
        </form>
    </div>
</div>
