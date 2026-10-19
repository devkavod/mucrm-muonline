<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Alterar Avatar']) ?>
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
            action="<?= e(to('user.character.profile.avatar.update', ['name' => $character->Name])) ?>"
            method="POST"
            enctype="multipart/form-data"
            x-data="{ fileName: '' }"
            class="space-y-6"
        >
            <?= csrf() ?>
            <div class="flex flex-col items-center justify-center">
                <label
                    for="avatar_image"
                    class="relative group w-full h-44 flex flex-col items-center justify-center border border-dashed border-zinc-800  rounded bg-zinc-900/30 hover:bg-zinc-900/50 hover:border-zinc-600 transition-all cursor-pointer overflow-hidden"
                >
                    <input
                        type="file"
                        name="avatar_image"
                        id="avatar_image"
                        class="hidden"
                        @change="fileName = $event.target.files[0].name"
                    />

                    <div class="flex flex-col items-center text-center p-6" x-show="!fileName">
                        <div
                            class="p-4 rounded-full bg-zinc-950 border border-zinc-800 mb-4 group-hover:scale-110 transition-transform"
                        >
                            <i data-lucide="image-plus" class="w-8 h-8 text-zinc-500"></i>
                        </div>
                        <p class="text-zinc-300 font-semibold">Clique para selecionar</p>
                        <p class="text-zinc-600 text-xs mt-2 uppercase tracking-tighter italic-none">
                            PNG, JPG ou GIF (Máx. 1MB)
                        </p>
                    </div>

                    <div
                        class="flex flex-col items-center text-center p-6 animate-in fade-in zoom-in"
                        x-show="fileName"
                        x-cloak
                    >
                        <div class="p-4 rounded-full bg-emerald-500/10 border border-emerald-500/20 mb-4">
                            <i data-lucide="file-check" class="w-8 h-8 text-emerald-500"></i>
                        </div>
                        <p class="text-emerald-500 font-bold text-sm" x-text="fileName"></p>
                        <p class="text-zinc-500 text-[10px] mt-2 uppercase">Arquivo pronto para upload</p>
                    </div>
                </label>
                <span class="text-red-500 text-xs"><?= e(error('avatar_image')) ?></span>
            </div>

            <div class="flex justify-center pt-4">
                <?= view('_components.web.button-submit', ['title' => 'Confirmar Alteração']) ?>
            </div>
        </form>
    </div>
</div>
