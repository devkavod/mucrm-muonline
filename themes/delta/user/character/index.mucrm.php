
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Gerenciar Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                Consulte os atributos e gerencie as informações do seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#3C3C39] bg-[#252424] px-4 py-2 text-xs font-semibold text-[#C5C6BE] transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] hover:text-white">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="grid min-w-0 grid-cols-1 items-start gap-3 lg:grid-cols-12">

            <div class="min-w-0 space-y-3 lg:col-span-4">

                <div class="border border-[#3C3C39] bg-[#171717]">

                    <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
                            Meu Personagem
                        </h2>

                    </div>

                    <div class="flex flex-col items-center p-4 text-center sm:p-5">

                        <div class="flex size-32 items-center justify-center border border-[#244B65] bg-[#101010] p-1 sm:size-36">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#201F1F]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-4 max-w-full break-words text-xl font-bold leading-tight text-white">
                            <?= e($character->Name) ?>
                        </h3>

                        <span class="mt-3 inline-flex max-w-full items-center border border-[#244B65] bg-[#092F4A] px-3 py-1.5 text-center text-xs font-semibold text-[#BAD8ED]">
                            <?= e(config('character.classes')[$character->Class]['name']) ?>
                        </span>

                    </div>

                </div>

                <div class="border border-[#3C3C39] bg-[#171717]">

                    <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
                            Localização Atual
                        </h2>

                    </div>

                    <div class="p-4">

                        <p class="break-words text-sm font-bold text-white">
                            <?= e(config('map')[$character->MapNumber]['name']) ?>
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-2">

                            <div class="flex items-center gap-2 border border-[#353535] bg-[#201F1F] px-3 py-2">

                                <span class="text-xs font-medium text-[#9D9D9D]">
                                    X
                                </span>

                                <span class="text-xs font-bold tabular-nums text-[#BAD8ED]">
                                    <?= e($character->MapPosX) ?>
                                </span>

                            </div>

                            <div class="flex items-center gap-2 border border-[#353535] bg-[#201F1F] px-3 py-2">

                                <span class="text-xs font-medium text-[#9D9D9D]">
                                    Y
                                </span>

                                <span class="text-xs font-bold tabular-nums text-[#BAD8ED]">
                                    <?= e($character->MapPosY) ?>
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="min-w-0 space-y-3 lg:col-span-8">

                <div class="min-w-0 border border-[#3C3C39] bg-[#171717]">

                    <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                        <?= view('_components.web.sub_title', ['title' => 'Atributos Base']) ?>

                    </div>

                    <div class="grid grid-cols-2 gap-2 p-3 sm:grid-cols-4 sm:p-4">

                        <div class="min-w-0 border border-[#353535] bg-[#201F1F] p-3 transition-colors hover:border-[#0D74BC] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#9D9D9D]">
                                Força
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-white">
                                <?= e($character->Strength) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#353535] bg-[#201F1F] p-3 transition-colors hover:border-[#0D74BC] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#9D9D9D]">
                                Agilidade
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-white">
                                <?= e($character->Dexterity) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#353535] bg-[#201F1F] p-3 transition-colors hover:border-[#0D74BC] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#9D9D9D]">
                                Vitalidade
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-white">
                                <?= e($character->Vitality) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#353535] bg-[#201F1F] p-3 transition-colors hover:border-[#0D74BC] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#9D9D9D]">
                                Energia
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-white">
                                <?= e($character->Energy) ?>
                            </p>

                        </div>

                        <?php if ((int) $character->Class === 64 || (int) $character->Class === 65): ?>

                            <div class="min-w-0 border border-[#244B65] bg-[#092F4A] p-3 transition-colors hover:border-[#0D74BC] sm:p-4">

                                <p class="text-xs font-semibold uppercase text-[#BAD8ED]">
                                    Comando
                                </p>

                                <p class="mt-3 break-all text-lg font-bold tabular-nums text-white">
                                    <?= e($character->Leadership) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="min-w-0 border border-[#3C3C39] bg-[#171717]">

                    <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                        <?= view('_components.web.sub_title', ['title' => 'Estatísticas Gerais']) ?>

                    </div>

                    <div class="divide-y divide-[#353535]">

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#C5C6BE]">
                                Resets Totais
                            </span>

                            <span class="border border-[#3C3C39] bg-[#201F1F] px-3 py-1.5 text-xs font-bold tabular-nums text-white">
                                <?= e($character->{config('user.character.columns_profile.resets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#C5C6BE]">
                                Master Resets
                            </span>

                            <span class="border border-[#244B65] bg-[#092F4A] px-3 py-1.5 text-xs font-bold tabular-nums text-[#BAD8ED]">
                                <?= e($character->{config('user.character.columns_profile.mresets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#C5C6BE]">
                                Pontos de Assassinato (PK)
                            </span>

                            <span class="border border-[#F65151]/30 bg-[#F65151]/10 px-3 py-1.5 text-xs font-bold tabular-nums text-[#F65151]">
                                <?= e($character->{config('user.character.columns_profile.pk')}) ?> kills
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#C5C6BE]">
                                Status de Herói
                            </span>

                            <span class="border border-[#244B65] bg-[#092F4A] px-3 py-1.5 text-xs font-bold text-[#BAD8ED]">
                                <?= e($character->{config('user.character.columns_profile.hero')}) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="min-w-0 border border-[#3C3C39] bg-[#171717]">

            <div class="border-b border-[#3C3C39] bg-[#101010] px-4 py-3">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
                    Gerenciamento do Personagem
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                    Selecione uma das opções disponíveis para modificar seu personagem.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-2 p-3 sm:p-4 lg:grid-cols-4">

                <?php if (config('user.character.previlegy.avatar.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.avatar', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#353535] bg-[#201F1F] px-3 py-3 transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] sm:px-4">

                        <span class="break-words text-sm font-bold text-white transition-colors group-hover:text-[#BAD8ED]">
                            Alterar Avatar
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#9D9D9D] transition-colors group-hover:text-[#B0C6D5]">
                            Imagem de perfil
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.nickname.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.nickname', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#353535] bg-[#201F1F] px-3 py-3 transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] sm:px-4">

                        <span class="break-words text-sm font-bold text-white transition-colors group-hover:text-[#BAD8ED]">
                            Alterar Nickname
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#9D9D9D] transition-colors group-hover:text-[#B0C6D5]">
                            Nome do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.classe.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.classe', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#353535] bg-[#201F1F] px-3 py-3 transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] sm:px-4">

                        <span class="break-words text-sm font-bold text-white transition-colors group-hover:text-[#BAD8ED]">
                            Alterar Classe
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#9D9D9D] transition-colors group-hover:text-[#B0C6D5]">
                            Classe do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.move.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.move', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#353535] bg-[#201F1F] px-3 py-3 transition-colors hover:border-[#0D74BC] hover:bg-[#092F4A] sm:px-4">

                        <span class="break-words text-sm font-bold text-white transition-colors group-hover:text-[#BAD8ED]">
                            Mover Personagem
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#9D9D9D] transition-colors group-hover:text-[#B0C6D5]">
                            Alterar localização
                        </span>

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>
