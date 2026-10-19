<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Gerenciar Personagem']) ?>
    </div>

    <div class="flex justify-center my-6">
        <a
            href="<?= e(to('user.panel')) ?>"
            class="flex items-center gap-2 px-4 py-2  rounded border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
        </a>
    </div>

    <div class="px-4 mb-1"><?= view('_components.web.alert-message') ?></div>

    <div class="p-4 grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-zinc-900 border border-zinc-800 rounded p-6 flex flex-col items-center">
                <div class="relative group">
                    <div class="absolute inset-0 bg-zinc-100/5 blur-2xl rounded-full"></div>
                    <img
                        src="<?= e(avatar($character->Avatar)) ?>"
                        alt="<?= e($character->Name) ?>"
                        class="relative w-40 h-40 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.8)]" />
                </div>

                <div class="text-center mt-4">
                    <h2 class="text-zinc-100 font-bold text-xl tracking-tight"><?= e($character->Name) ?></h2>
                    <span
                        class="text-xs text-zinc-300 font-medium bg-zinc-950 px-3 py-1 rounded-full border border-zinc-800 mt-2 inline-block">
                        <?= e(config('character.classes')[$character->Class]['name']) ?>
                    </span>
                </div>
            </div>

            <div class="bg-zinc-900/50 border border-zinc-800 p-4 rounded flex items-center gap-3">
                <div>
                    <p class="text-[10px] uppercase font-bold text-zinc-600 leading-none">Localização Atual</p>
                    <p class="text-sm text-zinc-300 font-medium mt-1">
                        <?= e(config('map')[$character->MapNumber]['name']) ?>
                        <span class="text-zinc-500 text-xs">[<?= e($character->MapPosX) ?>x<?= e($character->MapPosY) ?>]</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 space-y-6">
            <?= view('_components.web.sub_title', ['title' => 'Atributos Base']) ?>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <div class="bg-zinc-900 border border-zinc-800 p-3  rounded text-center">
                    <p class="text-[10px] uppercase font-black text-zinc-500">Força</p>
                    <p class="text-lg font-bold text-zinc-100"><?= e($character->Strength) ?></p>
                </div>
                <div class="bg-zinc-900 border border-zinc-800 p-3  rounded text-center">
                    <p class="text-[10px] uppercase font-black text-zinc-500">Agilidade</p>
                    <p class="text-lg font-bold text-zinc-100"><?= e($character->Dexterity) ?></p>
                </div>
                <div class="bg-zinc-900 border border-zinc-800 p-3  rounded text-center">
                    <p class="text-[10px] uppercase font-black text-zinc-500">Vitalidade</p>
                    <p class="text-lg font-bold text-zinc-100"><?= e($character->Vitality) ?></p>
                </div>
                <div class="bg-zinc-900 border border-zinc-800 p-3  rounded text-center">
                    <p class="text-[10px] uppercase font-black text-zinc-500">Energia</p>
                    <p class="text-lg font-bold text-zinc-100"><?= e($character->Energy) ?></p>
                </div>
                <?php if ($character->class == 64 || $character->class == 65): ?>
                    <div class="bg-zinc-900 border border-zinc-800 p-3  rounded text-center border-t-zinc-600">
                        <p class="text-[10px] uppercase font-black text-zinc-500">Comando</p>
                        <p class="text-lg font-bold text-zinc-100"><?= e($character->Leadership) ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <?= view('_components.web.sub_title', ['title' => 'Estatísticas Gerais']) ?>

            <div class="bg-zinc-900/30 border border-zinc-900 rounded overflow-hidden divide-y divide-zinc-800">
                <div class="flex justify-between items-center p-3">
                    <span class="text-sm font-medium">Resets Totais</span>
                    <span class="text-zinc-100 font-bold bg-zinc-800 px-3 py-1 rounded text-xs">
                        <?= e($character->{config('user.character.columns_profile.resets')}) ?>
                    </span>
                </div>
                <div class="flex justify-between items-center p-3">
                    <span class="text-sm font-medium">Master Resets</span>
                    <span
                        class="text-amber-500 font-bold bg-amber-500/10 px-3 py-1 rounded text-xs border border-amber-500/20">
                        <?= e($character->{config('user.character.columns_profile.mresets')}) ?>
                    </span>
                </div>
                <div class="flex justify-between items-center p-3">
                    <span class="text-sm font-medium">Pontos de Assassinato (PK)</span>
                    <span class="text-rose-500 font-bold bg-rose-500/10 px-3 py-1 rounded text-xs border border-rose-500/20">
                        <?= e($character->{config('user.character.columns_profile.pk')}) ?> kills
                    </span>
                </div>
                <div class="flex justify-between items-center p-3">
                    <span class="text-sm font-medium">Status de Herói</span>
                    <span class="text-sky-500 font-bold bg-sky-500/10 px-3 py-1 rounded text-xs border border-sky-500/20">
                        <?= e($character->{config('user.character.columns_profile.hero')}) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-4 gap-4 p-4">
        <?php if (config('user.character.previlegy.avatar.active')): ?>
            <a
                href="<?= e(to('user.character.profile.avatar', ['name' => $character->Name])) ?>"
                class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                <i data-lucide="image-up" class="w-4 h-4"></i> Avatar</a>
        <?php endif; ?>
        <?php if (config('user.character.previlegy.nickname.active')): ?>
            <a
                href="<?= e(to('user.character.profile.nickname', ['name' => $character->Name])) ?>"
                class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                <i data-lucide="signature" class="w-4 h-4"></i> Nickname</a>
        <?php endif; ?>
        <?php if (config('user.character.previlegy.classe.active')): ?>
            <a
                href="<?= e(to('user.character.profile.classe', ['name' => $character->Name])) ?>"
                class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                <i data-lucide="user-star" class="w-4 h-4"></i> Classe</a>
        <?php endif; ?>
        <?php if (config('user.character.previlegy.move.active')): ?>
            <a
                href="<?= e(to('user.character.profile.move', ['name' => $character->Name])) ?>"
                class="px-2.5 py-2 flex items-center justify-center gap-2 rounded border border-zinc-700 text-sm text-center block bg-zinc-800 hover:bg-zinc-700">
                <i data-lucide="arrow-right-left" class="w-4 h-4"></i> Mover</a>
        <?php endif; ?>
    </div>
</div>