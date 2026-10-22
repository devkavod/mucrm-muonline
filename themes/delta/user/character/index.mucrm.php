
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div class="min-w-0">

            <?= view('_components.web.title', ['title' => 'Gerenciar Personagem']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Consulte os atributos e gerencie as informações do seu personagem.
            </p>

        </div>

        <a
            href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#806348] hover:text-[#E8C294]">

            Voltar à Minha Conta

        </a>

    </div>

    <div class="space-y-5 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-12">

            <div class="space-y-4 lg:col-span-4">

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                            Meu Personagem
                        </h2>

                    </div>

                    <div class="flex flex-col items-center p-5 text-center">

                        <div class="flex size-36 items-center justify-center rounded-full border border-[#71583C] bg-[#101114] p-1.5">

                            <img
                                src="<?= e(avatar($character->Avatar)) ?>"
                                alt="<?= e($character->Name) ?>"
                                class="size-full rounded-full object-cover" />

                        </div>

                        <h3 class="mt-4 max-w-full break-words text-xl font-bold tracking-tight text-[#F0ECE7]">
                            <?= e($character->Name) ?>
                        </h3>

                        <span class="mt-2 inline-flex rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#E8C294]">
                            <?= e(config('character.classes')[$character->Class]['name']) ?>
                        </span>

                    </div>

                </div>

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                            Localização Atual
                        </h2>

                    </div>

                    <div class="p-4">

                        <p class="text-sm font-bold text-[#F0ECE7]">
                            <?= e(config('map')[$character->MapNumber]['name']) ?>
                        </p>

                        <div class="mt-3 flex items-center gap-2">

                            <div class="rounded-md border border-white/10 bg-[#25262A] px-3 py-2">

                                <span class="text-xs font-medium text-[#969398]">
                                    X
                                </span>

                                <span class="ml-2 text-xs font-bold tabular-nums text-[#E8C294]">
                                    <?= e($character->MapPosX) ?>
                                </span>

                            </div>

                            <div class="rounded-md border border-white/10 bg-[#25262A] px-3 py-2">

                                <span class="text-xs font-medium text-[#969398]">
                                    Y
                                </span>

                                <span class="ml-2 text-xs font-bold tabular-nums text-[#E8C294]">
                                    <?= e($character->MapPosY) ?>
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="min-w-0 space-y-4 lg:col-span-8">

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                        <?= view('_components.web.sub_title', ['title' => 'Atributos Base']) ?>

                    </div>

                    <div class="grid grid-cols-2 gap-2 p-4 sm:grid-cols-4">

                        <div class="rounded-md border border-white/10 bg-[#25262A] p-4">

                            <p class="text-xs font-semibold text-[#A7A0A0]">
                                Força
                            </p>

                            <p class="mt-3 break-words text-xl font-bold tabular-nums text-[#E8C294]">
                                <?= e($character->Strength) ?>
                            </p>

                        </div>

                        <div class="rounded-md border border-white/10 bg-[#25262A] p-4">

                            <p class="text-xs font-semibold text-[#A7A0A0]">
                                Agilidade
                            </p>

                            <p class="mt-3 break-words text-xl font-bold tabular-nums text-[#E8C294]">
                                <?= e($character->Dexterity) ?>
                            </p>

                        </div>

                        <div class="rounded-md border border-white/10 bg-[#25262A] p-4">

                            <p class="text-xs font-semibold text-[#A7A0A0]">
                                Vitalidade
                            </p>

                            <p class="mt-3 break-words text-xl font-bold tabular-nums text-[#E8C294]">
                                <?= e($character->Vitality) ?>
                            </p>

                        </div>

                        <div class="rounded-md border border-white/10 bg-[#25262A] p-4">

                            <p class="text-xs font-semibold text-[#A7A0A0]">
                                Energia
                            </p>

                            <p class="mt-3 break-words text-xl font-bold tabular-nums text-[#E8C294]">
                                <?= e($character->Energy) ?>
                            </p>

                        </div>

                        <?php if ((int) $character->Class === 64 || (int) $character->Class === 65): ?>

                            <div class="rounded-md border border-[#71583C] bg-[#29241F] p-4">

                                <p class="text-xs font-semibold text-[#B9A48A]">
                                    Comando
                                </p>

                                <p class="mt-3 break-words text-xl font-bold tabular-nums text-[#E8C294]">
                                    <?= e($character->Leadership) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                        <?= view('_components.web.sub_title', ['title' => 'Estatísticas Gerais']) ?>

                    </div>

                    <div class="divide-y divide-white/10">

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">

                            <span class="text-xs font-medium text-[#B9B2AC]">
                                Resets Totais
                            </span>

                            <span class="rounded-md border border-white/10 bg-[#25262A] px-3 py-1.5 text-xs font-bold tabular-nums text-[#F0ECE7]">
                                <?= e($character->{config('user.character.columns_profile.resets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">

                            <span class="text-xs font-medium text-[#B9B2AC]">
                                Master Resets
                            </span>

                            <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-bold tabular-nums text-[#E8C294]">
                                <?= e($character->{config('user.character.columns_profile.mresets')}) ?>
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">

                            <span class="text-xs font-medium text-[#B9B2AC]">
                                Pontos de Assassinato (PK)
                            </span>

                            <span class="rounded-md border border-rose-500/20 bg-rose-500/10 px-3 py-1.5 text-xs font-bold tabular-nums text-rose-400">
                                <?= e($character->{config('user.character.columns_profile.pk')}) ?> kills
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">

                            <span class="text-xs font-medium text-[#B9B2AC]">
                                Status de Herói
                            </span>

                            <span class="rounded-md border border-sky-500/20 bg-sky-500/10 px-3 py-1.5 text-xs font-bold text-sky-400">
                                <?= e($character->{config('user.character.columns_profile.hero')}) ?>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

            <div class="border-b border-white/10 bg-[#25262A] px-4 py-3.5">

                <h2 class="text-sm font-bold text-[#F0ECE7]">
                    Gerenciamento do Personagem
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#969398]">
                    Selecione uma das opções disponíveis para modificar seu personagem.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-3 p-4 lg:grid-cols-4">

                <?php if (config('user.character.previlegy.avatar.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.avatar', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 flex-col justify-center rounded-md border border-white/10 bg-[#202125] px-4 py-3 transition-colors hover:border-[#806348] hover:bg-[#29241F]">

                        <span class="text-sm font-bold text-[#F0ECE7] transition-colors group-hover:text-[#E8C294]">
                            Alterar Avatar
                        </span>

                        <span class="mt-1.5 text-xs text-[#969398]">
                            Imagem de perfil
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.nickname.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.nickname', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 flex-col justify-center rounded-md border border-white/10 bg-[#202125] px-4 py-3 transition-colors hover:border-[#806348] hover:bg-[#29241F]">

                        <span class="text-sm font-bold text-[#F0ECE7] transition-colors group-hover:text-[#E8C294]">
                            Alterar Nickname
                        </span>

                        <span class="mt-1.5 text-xs text-[#969398]">
                            Nome do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.classe.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.classe', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 flex-col justify-center rounded-md border border-white/10 bg-[#202125] px-4 py-3 transition-colors hover:border-[#806348] hover:bg-[#29241F]">

                        <span class="text-sm font-bold text-[#F0ECE7] transition-colors group-hover:text-[#E8C294]">
                            Alterar Classe
                        </span>

                        <span class="mt-1.5 text-xs text-[#969398]">
                            Classe do personagem
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.character.previlegy.move.active')): ?>

                    <a
                        href="<?= e(to('user.character.profile.move', [
                            'name' => $character->Name
                        ])) ?>"
                        class="group flex min-h-20 flex-col justify-center rounded-md border border-white/10 bg-[#202125] px-4 py-3 transition-colors hover:border-[#806348] hover:bg-[#29241F]">

                        <span class="text-sm font-bold text-[#F0ECE7] transition-colors group-hover:text-[#E8C294]">
                            Mover Personagem
                        </span>

                        <span class="mt-1.5 text-xs text-[#969398]">
                            Alterar localização
                        </span>

                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>
