
<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Gerenciar Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                Consulte os atributos e gerencie as informações do seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#263244] bg-[#121821] px-4 py-2 text-xs font-semibold text-[#C9D3E0] transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36] hover:text-[#E8EEF6]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="grid min-w-0 grid-cols-1 items-start gap-3 lg:grid-cols-12">

            <div class="min-w-0 space-y-3 lg:col-span-4">

                <div class="border border-[#263244] bg-[#121821]">

                    <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                            Meu Personagem
                        </h2>

                    </div>

                    <div class="flex flex-col items-center p-4 text-center sm:p-5">

                        <div class="flex size-32 items-center justify-center border border-[#335069] bg-[#161D28] p-1 sm:size-36">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#19212D]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-4 max-w-full break-words text-xl font-bold leading-tight text-[#E8EEF6]">
                            <?= e($character->Name) ?>
                        </h3>

                        <span class="mt-3 inline-flex max-w-full items-center border border-[#335069] bg-[#0E2A36] px-3 py-1.5 text-center text-xs font-semibold text-[#38D3F2]">
                            <?= e(config('character.classes')[$character->Class]['name']) ?>
                        </span>

                    </div>

                </div>

                <div class="border border-[#263244] bg-[#121821]">

                    <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                            Localização Atual
                        </h2>

                    </div>

                    <div class="p-4">

                        <p class="break-words text-sm font-bold text-[#E8EEF6]">
                            <?= e(config('map')[$character->MapNumber]['name']) ?>
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-2">

                            <div class="flex items-center gap-2 border border-[#202B3A] bg-[#19212D] px-3 py-2">

                                <span class="text-xs font-medium text-[#8A97AA]">
                                    X
                                </span>

                                <span class="text-xs font-bold tabular-nums text-[#38D3F2]">
                                    <?= e($character->MapPosX) ?>
                                </span>

                            </div>

                            <div class="flex items-center gap-2 border border-[#202B3A] bg-[#19212D] px-3 py-2">

                                <span class="text-xs font-medium text-[#8A97AA]">
                                    Y
                                </span>

                                <span class="text-xs font-bold tabular-nums text-[#38D3F2]">
                                    <?= e($character->MapPosY) ?>
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="min-w-0 space-y-3 lg:col-span-8">

                <div class="min-w-0 border border-[#263244] bg-[#121821]">

                    <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                        <?= view('_components.web.sub_title', ['title' => 'Atributos Base']) ?>

                    </div>

                    <div class="grid grid-cols-2 gap-2 p-3 sm:grid-cols-4 sm:p-4">

                        <div class="min-w-0 border border-[#202B3A] bg-[#19212D] p-3 transition-colors hover:border-[#38D3F2] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#8A97AA]">
                                Força
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#E8EEF6]">
                                <?= e($character->Strength) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#202B3A] bg-[#19212D] p-3 transition-colors hover:border-[#38D3F2] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#8A97AA]">
                                Agilidade
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#E8EEF6]">
                                <?= e($character->Dexterity) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#202B3A] bg-[#19212D] p-3 transition-colors hover:border-[#38D3F2] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#8A97AA]">
                                Vitalidade
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#E8EEF6]">
                                <?= e($character->Vitality) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#202B3A] bg-[#19212D] p-3 transition-colors hover:border-[#38D3F2] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#8A97AA]">
                                Energia
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#E8EEF6]">
                                <?= e($character->Energy) ?>
                            </p>

                        </div>

                        <?php if ((int) $character->Class === 64 || (int) $character->Class === 65): ?>

                            <div class="min-w-0 border border-[#335069] bg-[#0E2A36] p-3 transition-colors hover:border-[#38D3F2] sm:p-4">

                                <p class="text-xs font-semibold uppercase text-[#38D3F2]">
                                    Comando
                                </p>

                                <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#E8EEF6]">
                                    <?= e($character->Leadership) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="min-w-0 border border-[#263244] bg-[#121821]">

                    <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                        <?= view('_components.web.sub_title', ['title' => 'Estatísticas Gerais']) ?>

                    </div>

                    <div class="divide-y divide-[#202B3A]">

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#C9D3E0]">
                                Resets Totais
                            </span>

                            <span class="border border-[#263244] bg-[#19212D] px-3 py-1.5 text-xs font-bold tabular-nums text-[#E8EEF6]">
                                <?= e($character->{config('user.character.columns_profile.resets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#C9D3E0]">
                                Master Resets
                            </span>

                            <span class="border border-[#335069] bg-[#0E2A36] px-3 py-1.5 text-xs font-bold tabular-nums text-[#38D3F2]">
                                <?= e($character->{config('user.character.columns_profile.mresets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#C9D3E0]">
                                Pontos de Assassinato (PK)
                            </span>

                            <span class="border border-[#F65151]/30 bg-[#F65151]/10 px-3 py-1.5 text-xs font-bold tabular-nums text-[#FF6B6B]">
                                <?= e($character->{config('user.character.columns_profile.pk')}) ?> kills
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#C9D3E0]">
                                Status de Herói
                            </span>

                            <span class="border border-[#335069] bg-[#0E2A36] px-3 py-1.5 text-xs font-bold text-[#38D3F2]">
                                <?= e($character->{config('user.character.columns_profile.hero')}) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="min-w-0 border border-[#263244] bg-[#121821]">

            <div class="border-b border-[#263244] bg-[#161D28] px-4 py-3">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                    Gerenciamento do Personagem
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                    Selecione uma das opções disponíveis para modificar seu personagem.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-2 p-3 sm:p-4 lg:grid-cols-4">

                <?php if (config('user.character.previlegy.avatar.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.avatar', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#202B3A] bg-[#19212D] px-3 py-3 transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#E8EEF6] transition-colors group-hover:text-[#38D3F2]">
                            Alterar Avatar
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#8A97AA] transition-colors group-hover:text-[#7FE3F7]">
                            Imagem de perfil
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.nickname.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.nickname', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#202B3A] bg-[#19212D] px-3 py-3 transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#E8EEF6] transition-colors group-hover:text-[#38D3F2]">
                            Alterar Nickname
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#8A97AA] transition-colors group-hover:text-[#7FE3F7]">
                            Nome do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.classe.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.classe', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#202B3A] bg-[#19212D] px-3 py-3 transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#E8EEF6] transition-colors group-hover:text-[#38D3F2]">
                            Alterar Classe
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#8A97AA] transition-colors group-hover:text-[#7FE3F7]">
                            Classe do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.move.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.move', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#202B3A] bg-[#19212D] px-3 py-3 transition-colors hover:border-[#38D3F2] hover:bg-[#0E2A36] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#E8EEF6] transition-colors group-hover:text-[#38D3F2]">
                            Mover Personagem
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#8A97AA] transition-colors group-hover:text-[#7FE3F7]">
                            Alterar localização
                        </span>

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>
