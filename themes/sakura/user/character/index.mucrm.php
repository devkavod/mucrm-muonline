
<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Gerenciar Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                Consulte os atributos e gerencie as informações do seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#D7DEDF] bg-[#FFFFFF] px-4 py-2 text-xs font-semibold text-[#313636] transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] hover:text-[#202525]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="mt-3 space-y-3">

        <?= view('_components.web.alert-message') ?>

        <div class="grid min-w-0 grid-cols-1 items-start gap-3 lg:grid-cols-12">

            <div class="min-w-0 space-y-3 lg:col-span-4">

                <div class="border border-[#D7DEDF] bg-[#FFFFFF]">

                    <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                            Meu Personagem
                        </h2>

                    </div>

                    <div class="flex flex-col items-center p-4 text-center sm:p-5">

                        <div class="flex size-32 items-center justify-center border border-[#D4DCDD] bg-[#F4F8F8] p-1 sm:size-36">

                            <div class="flex size-full items-center justify-center overflow-hidden bg-[#EFF3F3]">

                                <img
                                    src="<?= e(avatar($character->Avatar)) ?>"
                                    alt="<?= e($character->Name) ?>"
                                    class="size-full object-cover" />

                            </div>

                        </div>

                        <h3 class="mt-4 max-w-full break-words text-xl font-bold leading-tight text-[#202525]">
                            <?= e($character->Name) ?>
                        </h3>

                        <span class="mt-3 inline-flex max-w-full items-center border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-1.5 text-center text-xs font-semibold text-[#34989D]">
                            <?= e(config('character.classes')[$character->Class]['name']) ?>
                        </span>

                    </div>

                </div>

                <div class="border border-[#D7DEDF] bg-[#FFFFFF]">

                    <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                            Localização Atual
                        </h2>

                    </div>

                    <div class="p-4">

                        <p class="break-words text-sm font-bold text-[#202525]">
                            <?= e(config('map')[$character->MapNumber]['name']) ?>
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-2">

                            <div class="flex items-center gap-2 border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-2">

                                <span class="text-xs font-medium text-[#6E7576]">
                                    X
                                </span>

                                <span class="text-xs font-bold tabular-nums text-[#34989D]">
                                    <?= e($character->MapPosX) ?>
                                </span>

                            </div>

                            <div class="flex items-center gap-2 border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-2">

                                <span class="text-xs font-medium text-[#6E7576]">
                                    Y
                                </span>

                                <span class="text-xs font-bold tabular-nums text-[#34989D]">
                                    <?= e($character->MapPosY) ?>
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="min-w-0 space-y-3 lg:col-span-8">

                <div class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF]">

                    <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                        <?= view('_components.web.sub_title', ['title' => 'Atributos Base']) ?>

                    </div>

                    <div class="grid grid-cols-2 gap-2 p-3 sm:grid-cols-4 sm:p-4">

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3 transition-colors hover:border-[#34989D] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#6E7576]">
                                Força
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#202525]">
                                <?= e($character->Strength) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3 transition-colors hover:border-[#34989D] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#6E7576]">
                                Agilidade
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#202525]">
                                <?= e($character->Dexterity) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3 transition-colors hover:border-[#34989D] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#6E7576]">
                                Vitalidade
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#202525]">
                                <?= e($character->Vitality) ?>
                            </p>

                        </div>

                        <div class="min-w-0 border border-[#DEE5E6] bg-[#EFF3F3] p-3 transition-colors hover:border-[#34989D] sm:p-4">

                            <p class="text-xs font-semibold uppercase text-[#6E7576]">
                                Energia
                            </p>

                            <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#202525]">
                                <?= e($character->Energy) ?>
                            </p>

                        </div>

                        <?php if ((int) $character->Class === 64 || (int) $character->Class === 65): ?>

                            <div class="min-w-0 border border-[#D4DCDD] bg-[#EFF4F5] p-3 transition-colors hover:border-[#34989D] sm:p-4">

                                <p class="text-xs font-semibold uppercase text-[#34989D]">
                                    Comando
                                </p>

                                <p class="mt-3 break-all text-lg font-bold tabular-nums text-[#202525]">
                                    <?= e($character->Leadership) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF]">

                    <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                        <?= view('_components.web.sub_title', ['title' => 'Estatísticas Gerais']) ?>

                    </div>

                    <div class="divide-y divide-[#DEE5E6]">

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#313636]">
                                Resets Totais
                            </span>

                            <span class="border border-[#D7DEDF] bg-[#EFF3F3] px-3 py-1.5 text-xs font-bold tabular-nums text-[#202525]">
                                <?= e($character->{config('user.character.columns_profile.resets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#313636]">
                                Master Resets
                            </span>

                            <span class="border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-1.5 text-xs font-bold tabular-nums text-[#34989D]">
                                <?= e($character->{config('user.character.columns_profile.mresets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#313636]">
                                Pontos de Assassinato (PK)
                            </span>

                            <span class="border border-[#E25774]/30 bg-[#E25774]/10 px-3 py-1.5 text-xs font-bold tabular-nums text-[#D14B66]">
                                <?= e($character->{config('user.character.columns_profile.pk')}) ?> kills
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">

                            <span class="text-xs font-medium text-[#313636]">
                                Status de Herói
                            </span>

                            <span class="border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-1.5 text-xs font-bold text-[#34989D]">
                                <?= e($character->{config('user.character.columns_profile.hero')}) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF]">

            <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                    Gerenciamento do Personagem
                </h2>

                <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                    Selecione uma das opções disponíveis para modificar seu personagem.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-2 p-3 sm:p-4 lg:grid-cols-4">

                <?php if (config('user.character.previlegy.avatar.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.avatar', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3 transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]">
                            Alterar Avatar
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#6E7576] transition-colors group-hover:text-[#308D91]">
                            Imagem de perfil
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.nickname.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.nickname', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3 transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]">
                            Alterar Nickname
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#6E7576] transition-colors group-hover:text-[#308D91]">
                            Nome do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.classe.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.classe', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3 transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]">
                            Alterar Classe
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#6E7576] transition-colors group-hover:text-[#308D91]">
                            Classe do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.move.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.move', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3 transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]">
                            Mover Personagem
                        </span>

                        <span class="mt-1.5 text-xs leading-5 text-[#6E7576] transition-colors group-hover:text-[#308D91]">
                            Alterar localização
                        </span>

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>
