<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Alterar Classe']) ?>
    </div>

    <div class="p-6 space-y-6">
        <div class="flex justify-center">
            <a
                href="<?= e(to('user.character.profile', ['name' => $character->Name])) ?>"
                class="flex items-center gap-2 px-4 py-2  rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all"
            >
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
            </a>
        </div>

        <?= view('_components.web.alert-message') ?>

        <form
            action="<?= e(to('user.character.profile.classe.update', ['name' => $character->Name])) ?>"
            method="POST"
            class="space-y-6"
        >
            <?= csrf() ?>
            <div class="mb-5 space-y-1">
                <label for="classe" class="block text-zinc-400 text-xs font-medium tracking-wider mb-2">
                    Selecione sua nova classe
                </label>
                <select
                    name="classe"
                    id="classe"
                    class="w-full bg-zinc-900/50 border border-zinc-800  rounded py-2.5 px-4 text-zinc-100 text-sm transition-all duration-200 placeholder:text-zinc-600 outline-none focus:outline-none text-sm focus:border-zinc-500 focus:bg-zinc-900 focus:ring-1 focus:ring-zinc-500"
                >
                    <?php $_i = config('character.classes');

    if (count($_i ?? []) > 0): foreach (config('character.classes') as $key => $classe): ?> <?php if ($classe['active']): ?>
                    <option value="<?= e($key) ?>" <?= e($character->
        Class == $key ? 'selected' : '') ?>><?= e($classe['name']) ?>
                    </option>
                    <?php endif; ?> <?php endforeach;
    else: ?> <?php endif; ?>
                </select>
                <span class="text-red-500 text-xs"><?= e(error('classe')) ?></span>
            </div>
            <div class="flex justify-center pt-4">
                <?= view('_components.web.button-submit', ['title' => 'Confirmar Alteração']) ?>
            </div>
        </form>
    </div>
</div>
