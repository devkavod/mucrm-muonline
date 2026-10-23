<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Alterar Nickname']) ?>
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
            action="<?= e(to('user.character.profile.nickname.update', ['name' => $character->Name])) ?>"
            method="POST"
            class="space-y-6"
        >
            <?= csrf() ?> <?= view('_components.web.input', ['type' => 'text', 'label' => 'Novo Nickname', 'model' => 'nickname',
                'placeholder'                                      => 'Digite aqui']) ?>

            <div class="flex justify-center pt-4">
                <?= view('_components.web.button-submit', ['title' => 'Confirmar Alteração']) ?>
            </div>
        </form>
    </div>
</div>
