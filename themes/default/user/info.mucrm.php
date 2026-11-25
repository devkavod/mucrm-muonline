<div class="bg-zinc-950 text-zinc-400">
    <div
        class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Minha Conta']) ?>
    </div>

    <div class="px-1 pt-1">
        <span class="text-red-500 text-xs">
            <?= view('_components.web.alert-message') ?>
            <?= error('confirm_vip_remove') ?>
        </span>
        <?php if (auth()->{config('app.vip.column')} != 0): ?>
            <div class="p-3">

                <form action="<?= e(to('user.vip.remove')) ?>" method="POST"
                    class="flex items-end justify-between rounded-lg bg-neutral-900 px-2 pb-2">
                    <?= csrf() ?>
                    <?= method('PATCH') ?>

                    <div class="flex items-start gap-3">
                        <input type="checkbox" id="confirm_vip_remove" name="confirm_vip_remove"
                            class="mt-1 size-4 rounded border-zinc-300 text-red-600 focus:ring-red-500 transition cursor-pointer">

                        <label for="confirm_vip_remove" class="text-sm select-none cursor-pointer">
                            <span class="font-medium text-zinc-200">Estou ciente e desejo remover meu VIP atual</span>
                            <p class="text-xs text-red-300 mt-0.5">Sua conta retornará ao <strong>plano gratuito</strong>.
                            </p>
                        </label>
                    </div>

                    <button type="submit"
                        class="inline-flex mt-2 items-center justify-center gap-2 px-4 py-2 text-sm font-medium 
                text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-600 hover:text-white hover:border-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 shadow-sm active:scale-95">
                        <i data-lucide="trash-2" class="size-5"></i>
                        Remover VIP atual
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <div class="px-4 py-6">
        <div class="grid grid-cols-4 gap-4 py-4">
            <?php if (config('user.alter_email', true)): ?>
                <a href="<?= e(to('user.email')) ?>"
                    class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                    <i data-lucide="mail" class="w-4 h-4"></i> Email</a>
            <?php endif; ?>
            <?php if (config('user.alter_password', true)): ?>
                <a href="<?= e(to('user.password')) ?>"
                    class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                    <i data-lucide="key" class="w-4 h-4"></i> Senha</a>
            <?php endif; ?>
            <?php if (config('user.alter_personalid', true)): ?>
                <a href="<?= e(to('user.pid')) ?>"
                    class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                    <i data-lucide="shield-user" class="w-4 h-4"></i> Personal ID</a>
            <?php endif; ?>
            <a href="<?= e(to('user.tickets.index')) ?>"
                class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                <i data-lucide="headset" class="w-4 h-4"></i> Suporte</a>
            <a href="<?= e(to('user.forum.profile')) ?>"
                class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                <i data-lucide="messages-square" class="w-4 h-4"></i> Perfil do fórum</a>
            <?php if (auth()->is_streamer()): ?>
                <a href="<?= e(to('user.streamer.panel')) ?>"
                    class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                    <i data-lucide="radio" class="w-4 h-4"></i> Streamer</a>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
            <?php $_i = account()->get_coins();

            if (count($_i ?? []) > 0):
                foreach (account()->get_coins() as $coin): ?>
                    <div
                        class="bg-zinc-900/50 border border-zinc-800 p-4 rounded flex flex-col items-center justify-center transition hover:border-zinc-500/50 group">
                        <span
                            class="text-xs uppercase tracking-widest text-zinc-500 group-hover:text-zinc-500 transition"><?= e($coin['name']) ?></span>
                        <span class="text-xl font-bold text-zinc-100"><?= e($coin['value']) ?></span>
                    </div>
                <?php endforeach;
            else: ?>
                <p class="text-sm italic">Nenhuma moeda configurada.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="px-4 py-6">
        <?= view('_components.web.sub_title', ['title' => 'Meus Personagens']) ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-4">
            <?php $_i = account()->characters;

            if (count($_i ?? []) > 0):
                foreach ($_i as $character): ?>
                    <div
                        class="relative bg-zinc-900 border border-zinc-800  rounded group hover:shadow-2xl hover:shadow-zinc-500/10 transition-all duration-300">
                        <div class="flex flex-col items-center p-6 text-center">
                            <div class="relative mb-4">
                                <img class="w-20 h-20 rounded object-cover border border-zinc-800 group-hover:border-zinc-500 transition-all duration-500"
                                    src="<?= e(avatar($character->Avatar)) ?>" alt="<?= e($character->Name) ?>" />
                            </div>

                            <div class="mb-5">
                                <h3 class="text-zinc-100 font-bold text-lg leading-tight truncate w-full px-2">
                                    <?= e($character->Name) ?>
                                </h3>
                                <p class="text-xs text-zinc-300 mt-1">
                                    <?= e(config('character.classes')[$character->Class]['name']) ?>
                                </p>
                            </div>

                            <div class="relative flex flex-col items-center group/tooltip">
                                <span
                                    class="absolute bottom-full mb-2 hidden group-hover/tooltip:block bg-zinc-800 text-zinc-100 text-[10px] uppercase tracking-tighter px-2 py-1 rounded border border-zinc-600 whitespace-nowrap shadow-xl">
                                    Gerenciar personagem
                                    <span
                                        class="absolute top-full left-1/2 -tranzinc-x-1/2 border-8 border-transparent border-t-zinc-600"></span>
                                </span>

                                <a href="<?= e(to('user.character.profile', ['name' => $character->Name])) ?>"
                                    class="bg-zinc-800 hover:bg-zinc-700 text-zinc-400 hover:text-zinc-100 p-3  rounded transition-all duration-300 shadow-lg border border-zinc-700/50">
                                    <i data-lucide="settings"
                                        class="w-5 h-5 transition-transform group-hover/tooltip:rotate-90"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <div class="col-span-full py-10 text-center border-2 border-dashed border-zinc-800  rounded">
                    <p class="text-zinc-500">Você ainda não possui personagens nesta conta.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>