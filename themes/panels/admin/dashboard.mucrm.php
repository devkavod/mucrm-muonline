<?= view('panels.admin.components.title', ['title' => 'Dashboard Overview']) ?>

<div class="space-y-6 mt-4">
    <?= view('panels.admin.components.alert-message') ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div
            class="group p-5 bg-white rounded-2xl border border-zinc-100 hover:border-zinc-300 transition-all duration-300 shadow-sm hover:shadow-md">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="size-10 flex items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                    <i data-lucide="users" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400">Geral</span>
            </div>
            <h3 class="text-zinc-500 font-medium text-sm leading-tight">Total de Contas</h3>
            <p class="text-zinc-900 font-semibold text-3xl mt-1"><?= e($totalAccounts) ?></p>
        </div>

        <div
            class="group p-5 bg-white rounded-2xl border border-zinc-100 hover:border-zinc-300 transition-all duration-300 shadow-sm hover:shadow-md">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="size-10 flex items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                    <i data-lucide="swords" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400">Geral</span>
            </div>
            <h3 class="text-zinc-500 font-medium text-sm leading-tight">Total de Personagens</h3>
            <p class="text-zinc-900 font-semibold text-3xl mt-1"><?= e($totalCharacters) ?></p>
        </div>

        <div
            class="group p-5 bg-white rounded-2xl border border-zinc-100 hover:border-zinc-500/50 transition-all duration-300 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="size-10 flex items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                    <i data-lucide="globe" class="size-5"></i>
                </div>
                <span class="flex items-center text-[10px] text-zinc-600">
                    <span class="size-1.5 rounded-full bg-zinc-500 animate-pulse mr-1.5"></span> Live
                </span>
            </div>
            <h3 class="text-zinc-500 font-medium text-sm leading-tight">Players Online</h3>
            <p class="text-zinc-900 font-semibold text-3xl mt-1"><?= e($playersOnline) ?></p>
        </div>

        <div
            class="group p-5 bg-white rounded-2xl border border-zinc-100 hover:border-zinc-300 transition-all duration-300 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="size-10 flex items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                    <i data-lucide="crown" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400">Premium</span>
            </div>
            <h3 class="text-zinc-500 font-medium text-sm leading-tight">Total de Vips</h3>
            <p class="text-zinc-900 font-semibold text-3xl mt-1"><?= e($totalAccountsVip) ?></p>
        </div>

        <div
            class="group p-5 bg-white rounded-2xl border border-zinc-100 hover:border-zinc-500/50 transition-all duration-300 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="size-10 flex items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                    <i data-lucide="shield-off" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400">Segurança</span>
            </div>
            <h3 class="text-zinc-500 font-medium text-sm leading-tight">Contas Banidas</h3>
            <p class="text-zinc-900 font-semibold text-3xl mt-1"><?= e($totalAccountsBlocked) ?></p>
        </div>

        <div
            class="group p-5 bg-white rounded-2xl border border-zinc-100 hover:border-zinc-500/50 transition-all duration-300 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div
                    class="size-10 flex items-center justify-center rounded-xl bg-zinc-100 text-zinc-600 group-hover:bg-zinc-900 group-hover:text-white transition-colors">
                    <i data-lucide="user-minus" class="size-5"></i>
                </div>
                <span class="text-[10px] text-zinc-400">Segurança</span>
            </div>
            <h3 class="text-zinc-500 font-medium text-sm leading-tight">Personagens Banidos</h3>
            <p class="text-zinc-900 font-semibold text-3xl mt-1"><?= e($totalCharactersBlocked) ?></p>
        </div>
    </div>
</div>
