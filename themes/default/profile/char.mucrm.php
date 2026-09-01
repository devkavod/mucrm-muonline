<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => $profile->Name]) ?>
    <div class="bg-zinc-900/50 p-6 border-b border-zinc-900">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <div class="relative group">
                <div
                    class="absolute -inset-1 bg-gradient-to-b from-zinc-700 to-transparent rounded-full opacity-20 blur"
                ></div>
                <img
                    src="<?= e(avatar($profile->Avatar)) ?>"
                    alt="<?= e($profile->Name) ?>"
                    class="relative w-32 h-32 object-contain drop-shadow-[0_10px_20px_rgba(0,0,0,0.8)] transform group-hover:scale-105 transition-transform duration-500"
                />

                <?php if(!is_null($profile->G_Name)): ?>
                <a
                    href="<?= e(to('profile.show',['type' => 'guild', 'name' => $profile->G_Name])) ?>"
                    class="absolute -bottom-2 left-1/2 -translate-x-1/2 flex items-center gap-2 p-1 bg-zinc-900 border border-zinc-800 rounded text-[11px] font-semibold text-zinc-200 shadow-xl whitespace-nowrap"
                >
                    <?= mark($profile->G_Mark, 25) ?> <?= e($profile->G_Name) ?>
                </a>
                <?php endif; ?>
            </div>

            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-4 w-full">
                <div class="bg-zinc-900/30 p-3 rounded border border-zinc-800/50">
                    <span class="block text-[10px] text-zinc-500 font-semibold uppercase tracking-wider">Classe</span>
                    <span class="text-zinc-200 font-semibold"
                        ><?= e(config('character.classes')[$profile->Class]['name']) ?></span
                    >
                </div>
                <div class="bg-zinc-900/30 p-3 rounded border border-zinc-800/50">
                    <span class="block text-[10px] text-zinc-500 font-semibold uppercase tracking-wider"
                        >Localização</span
                    >
                    <span class="text-zinc-200 font-semibold">
                        <?= e(config('map')[$profile->MapNumber]['name']) ?>
                        <span class="text-zinc-600 text-xs ml-1"
                            >[<?= e($profile->MapPosX) ?>x<?= e($profile->MapPosY) ?>]</span
                        >
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6">
        <h3 class="text-zinc-500 text-[11px] font-semibold uppercase tracking-widest mb-4 flex items-center gap-2">
            <span class="w-8 h-[1px] bg-zinc-800"></span>
            Atributos do Personagem
        </h3>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Resets</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->Resets, 0, ',', '.')) ?></p>
            </div>
            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Master Resets</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->MResets, 0, ',', '.')) ?></p>
            </div>

            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Força</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->Strength, 0, ',', '.')) ?></p>
            </div>

            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Agilidade</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->Dexterity, 0, ',', '.')) ?></p>
            </div>

            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Vitalidade</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->Vitality, 0, ',', '.')) ?></p>
            </div>

            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Energia</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->Energy, 0, ',', '.')) ?></p>
            </div>

            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Level</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->cLevel, 0, ',', '.')) ?></p>
            </div>

            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Mata-Mata</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->matamata, 0, ',', '.')) ?></p>
            </div>
            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Pega-Pega</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->pegapega, 0, ',', '.')) ?></p>
            </div>
            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Sobrevivência</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->sobrevivencia  , 0, ',', '.')) ?></p>
            </div>
            <div class="bg-zinc-900/20 border border-zinc-900 p-4 rounded-md hover:border-zinc-800 transition-colors">
                <p class="text-[10px] font-semibold text-zinc-500 uppercase">Quiz</p>
                <p class="text-xl font-semibold text-zinc-100"><?= e(number_format($profile->quiz  , 0, ',', '.')) ?></p>
            </div>

            <?php if($profile->Class == 64 || $profile->Class == 65): ?>
            <div
                class="col-span-2 md:col-span-4 bg-zinc-900/40 border border-zinc-800 p-4 rounded-md flex justify-between items-center"
            >
                <p class="text-[11px] font-semibold text-zinc-400 uppercase tracking-widest">
                    Autoridade Real (Comando)
                </p>
                <p class="text-2xl font-semibold text-zinc-100">
                    <?= e(number_format($profile->Leadership, 0, ',', '.')) ?>
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
