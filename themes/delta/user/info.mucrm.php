
<?php
$coins = account()->get_coins();
$characters = account()->characters;
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Minha Conta']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Gerencie sua conta, consulte seus saldos e acesse seus personagens.
        </p>

    </div>

    <div class="space-y-8 p-4 sm:p-5">

        <section class="space-y-4">

            <div class="flex items-center justify-between gap-3 border-b border-white/10 pb-3">

                <div>
                    <h2 class="text-sm font-bold text-[#F0ECE7]">
                        Configurações da Conta
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-[#969398]">
                        Acesse as opções de gerenciamento da sua conta.
                    </p>
                </div>

            </div>

            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

                <?php if (config('user.alter_email', true)): ?>

                    <a
                        href="<?= e(to('user.email')) ?>"
                        class="group flex min-h-20 flex-col justify-center rounded-lg border border-white/10 bg-[#1C1D21] px-4 py-3 transition-colors hover:border-[#806348] hover:bg-[#252321]">

                        <span class="text-sm font-bold text-[#EDEAE6] transition-colors group-hover:text-[#E8C294]">
                            Alterar Email
                        </span>

                        <span class="mt-1 text-xs text-[#969398]">
                            Dados de contato
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.alter_password', true)): ?>

                    <a
                        href="<?= e(to('user.password')) ?>"
                        class="group flex min-h-20 flex-col justify-center rounded-lg border border-white/10 bg-[#1C1D21] px-4 py-3 transition-colors hover:border-[#806348] hover:bg-[#252321]">

                        <span class="text-sm font-bold text-[#EDEAE6] transition-colors group-hover:text-[#E8C294]">
                            Alterar Senha
                        </span>

                        <span class="mt-1 text-xs text-[#969398]">
                            Segurança da conta
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.alter_personalid', true)): ?>

                    <a
                        href="<?= e(to('user.pid')) ?>"
                        class="group flex min-h-20 flex-col justify-center rounded-lg border border-white/10 bg-[#1C1D21] px-4 py-3 transition-colors hover:border-[#806348] hover:bg-[#252321]">

                        <span class="text-sm font-bold text-[#EDEAE6] transition-colors group-hover:text-[#E8C294]">
                            Personal ID
                        </span>

                        <span class="mt-1 text-xs text-[#969398]">
                            Gerenciar identificação
                        </span>

                    </a>

                <?php endif; ?>

                <a
                    href="<?= e(to('user.tickets.index')) ?>"
                    class="group flex min-h-20 flex-col justify-center rounded-lg border border-white/10 bg-[#1C1D21] px-4 py-3 transition-colors hover:border-[#806348] hover:bg-[#252321]">

                    <span class="text-sm font-bold text-[#EDEAE6] transition-colors group-hover:text-[#E8C294]">
                        Suporte
                    </span>

                    <span class="mt-1 text-xs text-[#969398]">
                        Meus atendimentos
                    </span>

                </a>

            </div>

        </section>

        <section class="space-y-4">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-3">

                <div>

                    <h2 class="text-sm font-bold text-[#F0ECE7]">
                        Minhas Moedas
                    </h2>

                    <p class="mt-1 text-xs leading-5 text-[#969398]">
                        Consulte seus saldos disponíveis.
                    </p>

                </div>

            </div>

            <?php if (count($coins ?? []) > 0): ?>

                <div class="grid grid-cols-2 gap-3 md:grid-cols-4">

                    <?php foreach ($coins as $coin): ?>

                        <div class="flex min-w-0 flex-col justify-center rounded-lg border border-white/10 bg-[#1C1D21] p-4 transition-colors hover:border-[#806348]">

                            <span class="truncate text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                                <?= e($coin['name']) ?>
                            </span>

                            <span class="mt-3 break-words text-xl font-bold tabular-nums tracking-tight text-[#E8C294]">
                                <?= e($coin['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-4 py-8 text-center">

                    <p class="text-xs text-[#969398]">
                        Nenhuma moeda configurada.
                    </p>

                </div>

            <?php endif; ?>

        </section>

        <section class="space-y-4">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-3">

                <div>

                    <?= view('_components.web.sub_title', ['title' => 'Meus Personagens']) ?>

                    <p class="mt-2 text-xs leading-5 text-[#969398]">
                        Visualize e gerencie os personagens vinculados à sua conta.
                    </p>

                </div>

                <span class="rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold tabular-nums text-[#D6AF80]">
                    <?= e(count($characters ?? [])) ?> personagens
                </span>

            </div>

            <?php if (count($characters ?? []) > 0): ?>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

                    <?php foreach ($characters as $character): ?>

                        <article class="group flex min-w-0 flex-col overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21] transition-colors hover:border-[#806348]">

                            <div class="flex flex-1 flex-col items-center px-4 py-6 text-center">

                                <div class="flex size-24 items-center justify-center rounded-full border border-[#71583C] bg-[#101114] p-1 transition-colors group-hover:border-[#C49B6B]">

                                    <img
                                        src="<?= e(avatar($character->Avatar)) ?>"
                                        alt="<?= e($character->Name) ?>"
                                        class="size-full rounded-full object-cover" />

                                </div>

                                <div class="mt-4 w-full min-w-0">

                                    <h3
                                        class="truncate text-base font-bold text-[#F0ECE7]"
                                        title="<?= e($character->Name) ?>">

                                        <?= e($character->Name) ?>

                                    </h3>

                                    <p class="mt-2 text-xs font-medium text-[#C49B6B]">
                                        <?= e(config('character.classes')[$character->Class]['name']) ?>
                                    </p>

                                </div>

                            </div>

                            <div class="border-t border-white/10 bg-[#191A1E] p-3">

                                <a
                                    href="<?= e(to('user.character.profile', [
                                        'name' => $character->Name
                                    ])) ?>"
                                    class="inline-flex min-h-10 w-full items-center justify-center rounded-md border border-[#71583C] bg-[#29241F] px-4 py-2.5 text-xs font-bold text-[#E8C294] transition-colors hover:border-[#C49B6B] hover:bg-[#3A2F23]">

                                    Gerenciar Personagem

                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                    <h3 class="text-sm font-bold text-[#F0ECE7]">
                        Nenhum personagem encontrado
                    </h3>

                    <p class="mt-2 text-xs leading-6 text-[#969398]">
                        Você ainda não possui personagens vinculados a esta conta.
                    </p>

                </div>

            <?php endif; ?>

        </section>

    </div>

</section>
