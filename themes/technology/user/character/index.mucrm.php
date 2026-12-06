
<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Gerenciar Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Consulte os atributos e gerencie as informações do seu personagem.
            </p>

        </div>

        <a href="<?= e(to('user.panel')) ?>" class="tc-back">&laquo; Voltar à Minha Conta</a>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="grid min-w-0 grid-cols-1 items-start gap-3 lg:grid-cols-12">

            <div class="min-w-0 space-y-3 lg:col-span-4">

                <div class="border border-[#1a1a1a] bg-[#0d0d0d]">

                    <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                            Meu Personagem
                        </h2>

                    </div>

                    <div class="flex flex-col items-center p-4 text-center sm:p-5">

                        <div class="flex size-32 items-center justify-center border border-[#191919] bg-[#101010] p-1 sm:size-36">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#121212]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-4 max-w-full break-words text-xl font-bold leading-tight text-[#EFEFEF]">
                            <?= e($character->Name) ?>
                        </h3>

                        <span class="mt-3 inline-flex max-w-full items-center text-center text-xs font-semibold text-[#4EA4A5]">
                            <?= e(config('character.classes')[$character->Class]['name']) ?>
                        </span>

                    </div>

                </div>

                <div class="border border-[#1a1a1a] bg-[#0d0d0d]">

                    <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                            Localização Atual
                        </h2>

                    </div>

                    <div class="p-4">

                        <p class="break-words text-sm font-bold text-[#EFEFEF]">
                            <?= e(config('map')[$character->MapNumber]['name']) ?>
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-2">

                            <div class="flex items-center gap-2 border border-[#161616] bg-[#121212] px-3 py-2">

                                <span class="text-xs font-medium text-[#9A9A9A]">
                                    X
                                </span>

                                <span class="text-xs font-bold tabular-nums text-[#4EA4A5]">
                                    <?= e($character->MapPosX) ?>
                                </span>

                            </div>

                            <div class="flex items-center gap-2 border border-[#161616] bg-[#121212] px-3 py-2">

                                <span class="text-xs font-medium text-[#9A9A9A]">
                                    Y
                                </span>

                                <span class="text-xs font-bold tabular-nums text-[#4EA4A5]">
                                    <?= e($character->MapPosY) ?>
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="min-w-0 space-y-3 lg:col-span-8">

                <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d]">

                    <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                        <?= view('_components.web.sub_title', ['title' => 'Atributos Base']) ?>

                    </div>

                    <div class="grid grid-cols-2 gap-2 p-3 sm:grid-cols-4 sm:p-4">

                        <div class="min-w-0 border border-[#161616] bg-[#121212] p-3 transition-colors hover:border-[#4EA4A5] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#9A9A9A]">
                                Força
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#EFEFEF]">
                                <?= e($character->Strength) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#161616] bg-[#121212] p-3 transition-colors hover:border-[#4EA4A5] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#9A9A9A]">
                                Agilidade
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#EFEFEF]">
                                <?= e($character->Dexterity) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#161616] bg-[#121212] p-3 transition-colors hover:border-[#4EA4A5] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#9A9A9A]">
                                Vitalidade
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#EFEFEF]">
                                <?= e($character->Vitality) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#161616] bg-[#121212] p-3 transition-colors hover:border-[#4EA4A5] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#9A9A9A]">
                                Energia
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#EFEFEF]">
                                <?= e($character->Energy) ?>
                            </p>

                        </div>

                        <?php if ((int) $character->Class === 64 || (int) $character->Class === 65): ?>

                            <div class="min-w-0 border border-[#191919] bg-[#111111] p-3 transition-colors hover:border-[#4EA4A5] sm:p-4">

                                <p class="text-xs font-semibold uppercase text-[#4EA4A5]">
                                    Comando
                                </p>

                                <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#EFEFEF]">
                                    <?= e($character->Leadership) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d]">

                    <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                        <?= view('_components.web.sub_title', ['title' => 'Estatísticas Gerais']) ?>

                    </div>

                    <div class="divide-y divide-[#161616]">

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#D4D4D4]">
                                Resets Totais
                            </span>

                            <span class="border border-[#1a1a1a] bg-[#121212] px-3 py-1.5 text-xs font-bold tabular-nums text-[#EFEFEF]">
                                <?= e($character->{config('user.character.columns_profile.resets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#D4D4D4]">
                                Master Resets
                            </span>

                            <span class="text-xs font-bold tabular-nums text-[#4EA4A5]">
                                <?= e($character->{config('user.character.columns_profile.mresets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#D4D4D4]">
                                Pontos de Assassinato (PK)
                            </span>

                            <span class="border border-[#F65151]/30 bg-[#F65151]/10 px-3 py-1.5 text-xs font-bold tabular-nums text-[#FF6B6B]">
                                <?= e($character->{config('user.character.columns_profile.pk')}) ?> kills
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#D4D4D4]">
                                Status de Herói
                            </span>

                            <span class="text-xs font-bold text-[#4EA4A5]">
                                <?= e($character->{config('user.character.columns_profile.hero')}) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d]">

            <div class="border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                    Gerenciamento do Personagem
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                    Selecione uma das opções disponíveis para modificar seu personagem.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-2 p-3 sm:p-4 lg:grid-cols-4">

                <?php if (config('user.character.previlegy.avatar.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.avatar', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#161616] bg-[#121212] px-3 py-3 transition-colors hover:border-[#4EA4A5] hover:bg-[#111111] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#EFEFEF] transition-colors group-hover:text-[#4EA4A5]">
                            Alterar Avatar
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#9A9A9A] transition-colors group-hover:text-[#BBBBBB]">
                            Imagem de perfil
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.nickname.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.nickname', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#161616] bg-[#121212] px-3 py-3 transition-colors hover:border-[#4EA4A5] hover:bg-[#111111] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#EFEFEF] transition-colors group-hover:text-[#4EA4A5]">
                            Alterar Nickname
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#9A9A9A] transition-colors group-hover:text-[#BBBBBB]">
                            Nome do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.classe.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.classe', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#161616] bg-[#121212] px-3 py-3 transition-colors hover:border-[#4EA4A5] hover:bg-[#111111] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#EFEFEF] transition-colors group-hover:text-[#4EA4A5]">
                            Alterar Classe
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#9A9A9A] transition-colors group-hover:text-[#BBBBBB]">
                            Classe do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.move.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.move', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#161616] bg-[#121212] px-3 py-3 transition-colors hover:border-[#4EA4A5] hover:bg-[#111111] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#EFEFEF] transition-colors group-hover:text-[#4EA4A5]">
                            Mover Personagem
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#9A9A9A] transition-colors group-hover:text-[#BBBBBB]">
                            Alterar localização
                        </span>

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>
