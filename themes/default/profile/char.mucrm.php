<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => $profile->Name]) ?>
    </div>

    <div class="bg-zinc-900/40 p-6 border-b border-zinc-900">
        <div class="flex flex-col md:flex-row items-center gap-6">
            <div class="relative group shrink-0">
                <div class="absolute -inset-1 bg-gradient-to-b from-zinc-700 to-transparent rounded-full opacity-20 blur"></div>
                <img
                    src="<?= e(avatar($profile->Avatar)) ?>"
                    alt="<?= e($profile->Name) ?>"
                    class="relative w-28 h-28 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.8)] transform group-hover:scale-105 transition-transform duration-300" />

                <?php if (!is_null($profile->G_Name)): ?>
                    <a
                        href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $profile->G_Name])) ?>"
                        class="absolute -bottom-2 left-1/2 -translate-x-1/2 flex items-center gap-1.5 px-2 py-1 bg-zinc-900/90 border border-zinc-800  rounded text-[11px] font-medium text-zinc-200 shadow-xl whitespace-nowrap hover:border-zinc-700 transition-colors">
                        <?= mark($profile->G_Mark, 20) ?> <span><?= e($profile->G_Name) ?></span>
                    </a>
                <?php endif; ?>
            </div>

            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3 w-full">
                <div class="bg-zinc-900/50 p-3 rounded border border-zinc-800/60 flex flex-col justify-center">
                    <span class="text-[10px] text-zinc-500 font-semibold uppercase tracking-wider">Classe</span>
                    <span class="text-zinc-100 font-semibold text-sm mt-0.5"><?= e(config('character.classes')[$profile->Class]['name']) ?></span>
                </div>
                <div class="bg-zinc-900/50 p-3 rounded border border-zinc-800/60 flex flex-col justify-center">
                    <span class="text-[10px] text-zinc-500 font-semibold uppercase tracking-wider">Localização</span>
                    <span class="text-zinc-100 font-semibold text-sm mt-0.5">
                        <?= e(config('map')[$profile->MapNumber]['name']) ?>
                        <span class="text-zinc-500 text-xs font-mono ml-1">[<?= e($profile->MapPosX) ?>x<?= e($profile->MapPosY) ?>]</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6 space-y-6">
        <div>
            <h3 class="text-zinc-500 text-[10px] font-bold uppercase tracking-widest mb-3 flex items-center gap-2">
                <span class="w-4 h-[1px] bg-zinc-800"></span>
                Estatísticas de Reset & Nível
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-3 gap-3">
                <div class="bg-zinc-900/30 border border-zinc-900 p-3 rounded hover:border-zinc-800 transition-colors">
                    <p class="text-[10px] font-semibold text-zinc-500 uppercase">Level</p>
                    <p class="text-lg font-bold text-zinc-100 mt-1"><?= e(number_format($profile->cLevel, 0, ',', '.')) ?></p>
                </div>

                <div class="bg-zinc-900/30 border border-zinc-900 p-3 rounded hover:border-zinc-800 transition-colors">
                    <p class="text-[10px] font-semibold text-zinc-500 uppercase">Resets</p>
                    <p class="text-lg font-bold text-zinc-100 mt-1"><?= e(number_format($profile->{config('user.character.columns_profile.resets')}, 0, ',', '.')) ?></p>
                </div>

                <div class="bg-zinc-900/30 border border-zinc-900 p-3 rounded hover:border-zinc-800 transition-colors">
                    <p class="text-[10px] font-semibold text-zinc-500 uppercase">Diário</p>
                    <p class="text-lg font-bold text-zinc-100 mt-1"><?= e(number_format($profile->{config('user.character.columns_profile.resets_daily')}, 0, ',', '.')) ?></p>
                </div>

                <div class="bg-zinc-900/30 border border-zinc-900 p-3 rounded hover:border-zinc-800 transition-colors">
                    <p class="text-[10px] font-semibold text-zinc-500 uppercase">Semanal</p>
                    <p class="text-lg font-bold text-zinc-100 mt-1"><?= e(number_format($profile->{config('user.character.columns_profile.resets_weekly')}, 0, ',', '.')) ?></p>
                </div>

                <div class="bg-zinc-900/30 border border-zinc-900 p-3 rounded hover:border-zinc-800 transition-colors">
                    <p class="text-[10px] font-semibold text-zinc-500 uppercase">Mensal</p>
                    <p class="text-lg font-bold text-zinc-100 mt-1"><?= e(number_format($profile->{config('user.character.columns_profile.resets_monthly')}, 0, ',', '.')) ?></p>
                </div>

                <div class="bg-zinc-900/30 border border-zinc-900 p-3 rounded hover:border-zinc-800 transition-colors">
                    <p class="text-[10px] font-semibold text-zinc-500 uppercase">Master Reset</p>
                    <p class="text-lg font-bold text-zinc-100 mt-1"><?= e(number_format($profile->{config('user.character.columns_profile.mresets')}, 0, ',', '.')) ?></p>
                </div>
            </div>
        </div>

        <!-- Atributos Base -->
        <div>
            <h3 class="text-zinc-500 text-[10px] font-bold uppercase tracking-widest mb-3 flex items-center gap-2">
                <span class="w-4 h-[1px] bg-zinc-800"></span>
                Pontos de Atributos
            </h3>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="bg-zinc-900/30 border border-zinc-900 p-3.5 rounded hover:border-zinc-800 transition-colors">
                    <span class="text-[10px] font-semibold text-zinc-500 uppercase tracking-wide">Força</span>
                    <p class="text-xl font-bold text-zinc-100 mt-1"><?= e(number_format($profile->Strength, 0, ',', '.')) ?></p>
                </div>

                <div class="bg-zinc-900/30 border border-zinc-900 p-3.5 rounded hover:border-zinc-800 transition-colors">
                    <span class="text-[10px] font-semibold text-zinc-500 uppercase tracking-wide">Agilidade</span>
                    <p class="text-xl font-bold text-zinc-100 mt-1"><?= e(number_format($profile->Dexterity, 0, ',', '.')) ?></p>
                </div>

                <div class="bg-zinc-900/30 border border-zinc-900 p-3.5 rounded hover:border-zinc-800 transition-colors">
                    <span class="text-[10px] font-semibold text-zinc-500 uppercase tracking-wide">Vitalidade</span>
                    <p class="text-xl font-bold text-zinc-100 mt-1"><?= e(number_format($profile->Vitality, 0, ',', '.')) ?></p>
                </div>

                <div class="bg-zinc-900/30 border border-zinc-900 p-3.5 rounded hover:border-zinc-800 transition-colors">
                    <span class="text-[10px] font-semibold text-zinc-500 uppercase tracking-wide">Energia</span>
                    <p class="text-xl font-bold text-zinc-100 mt-1"><?= e(number_format($profile->Energy, 0, ',', '.')) ?></p>
                </div>

                <?php if ($profile->Class == 64 || $profile->Class == 65): ?>
                    <div class="col-span-2 sm:col-span-4 bg-zinc-900/40 border border-zinc-800/80 p-3.5 rounded flex justify-between items-center">
                        <div>
                            <span class="text-[10px] font-semibold text-zinc-400 uppercase tracking-widest block">Autoridade Real</span>
                            <span class="text-xs text-zinc-500 font-medium">Comando (Dark Lord)</span>
                        </div>
                        <p class="text-2xl font-bold text-zinc-100">
                            <?= e(number_format($profile->Leadership, 0, ',', '.')) ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?= view('profile.equipment', ['equipment' => $equipment ?? []]) ?>
    </div>
</div>