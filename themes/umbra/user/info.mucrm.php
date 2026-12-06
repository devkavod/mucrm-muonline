
<?php
$coins = account()->get_coins();
$characters = account()->characters;
?>

<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <div class="border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Minha Conta']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Gerencie sua conta, consulte seus saldos e acesse seus personagens.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <section class="min-w-0 border border-[#361e4c] bg-[#1a0e25]">

            <div class="border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                    Configurações da Conta
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#9C82B2]">
                    Acesse as opções de gerenciamento da sua conta.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-2 p-3 sm:p-4 lg:grid-cols-4">

                <?php if (config('user.alter_email', true)): ?>

                    <a
                        href="<?= e(to('user.email')) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#2E1940] bg-[#241432] px-3 py-3 transition-colors hover:border-[#873BEF] hover:bg-[#200B39] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#EFE7F7] transition-colors group-hover:text-[#873BEF]">
                            Alterar Email
                        </span>

                        <span class="mt-1 text-xs leading-5 text-[#9C82B2] transition-colors group-hover:text-[#B281F5]">
                            Dados de contato
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.alter_password', true)): ?>

                    <a
                        href="<?= e(to('user.password')) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#2E1940] bg-[#241432] px-3 py-3 transition-colors hover:border-[#873BEF] hover:bg-[#200B39] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#EFE7F7] transition-colors group-hover:text-[#873BEF]">
                            Alterar Senha
                        </span>

                        <span class="mt-1 text-xs leading-5 text-[#9C82B2] transition-colors group-hover:text-[#B281F5]">
                            Segurança da conta
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.alter_personalid', true)): ?>

                    <a
                        href="<?= e(to('user.pid')) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#2E1940] bg-[#241432] px-3 py-3 transition-colors hover:border-[#873BEF] hover:bg-[#200B39] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#EFE7F7] transition-colors group-hover:text-[#873BEF]">
                            Personal ID
                        </span>

                        <span class="mt-1 text-xs leading-5 text-[#9C82B2] transition-colors group-hover:text-[#B281F5]">
                            Gerenciar identificação
                        </span>

                    </a>

                <?php endif; ?>

                <a
                    href="<?= e(to('user.tickets.index')) ?>"
                    class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#2E1940] bg-[#241432] px-3 py-3 transition-colors hover:border-[#873BEF] hover:bg-[#200B39] sm:px-4">

                    <span class="break-words text-sm font-bold text-[#EFE7F7] transition-colors group-hover:text-[#873BEF]">
                        Suporte
                    </span>

                    <span class="mt-1 text-xs leading-5 text-[#9C82B2] transition-colors group-hover:text-[#B281F5]">
                        Meus atendimentos
                    </span>

                </a>

            </div>

        </section>

        <section class="min-w-0 border border-[#361e4c] bg-[#1a0e25]">

            <div class="border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                    Minhas Moedas
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#9C82B2]">
                    Consulte seus saldos disponíveis.
                </p>

            </div>

            <?php if (count($coins ?? []) > 0): ?>

                <div class="grid grid-cols-2 gap-2 p-3 sm:p-4 md:grid-cols-4">

                    <?php foreach ($coins as $coin): ?>

                        <div class="group flex min-w-0 flex-col justify-center border border-[#2E1940] bg-[#241432] p-3 transition-colors hover:border-[#873BEF] hover:bg-[#1a0e25] sm:p-4">

                            <span class="truncate text-xs font-semibold uppercase tracking-wide text-[#9C82B2]"
                                title="<?= e($coin['name']) ?>">
                                <?= e($coin['name']) ?>
                            </span>

                            <span class="mt-3 break-all text-lg font-bold tabular-nums text-[#873BEF] sm:text-xl">
                                <?= e($coin['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="p-3 sm:p-4">

                    <div class="border border-[#2E1940] bg-[#241432] px-4 py-8 text-center">

                        <p class="text-xs text-[#9C82B2]">
                            Nenhuma moeda configurada.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </section>

        <section class="min-w-0 border border-[#361e4c] bg-[#1a0e25]">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#361e4c] bg-[#20112D] px-4 py-3">

                <div class="min-w-0">

                    <?= view('_components.web.sub_title', ['title' => 'Meus Personagens']) ?>

                    <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
                        Visualize e gerencie os personagens vinculados à sua conta.
                    </p>

                </div>

                <span class="shrink-0 border border-[#4e2676] bg-[#200B39] px-3 py-2 text-xs font-semibold tabular-nums text-[#873BEF]">
                    <?= e(count($characters ?? [])) ?> personagens
                </span>

            </div>

            <?php if (count($characters ?? []) > 0): ?>

                <div class="grid min-w-0 grid-cols-1 gap-3 p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-4">

                    <?php foreach ($characters as $character): ?>

                        <article class="group flex min-w-0 flex-col border border-[#361e4c] bg-[#241432] transition-colors hover:border-[#873BEF]">

                            <div class="flex flex-1 flex-col items-center px-4 py-5 text-center">

                                <div class="flex size-24 shrink-0 items-center justify-center border border-[#361e4c] bg-[#20112D] p-1 transition-colors group-hover:border-[#873BEF]">

                                    <div class="flex size-full items-center justify-center overflow-hidden bg-[#1a0e25]">

                                        <img
                                            src="<?= e(avatar($character->Avatar)) ?>"
                                            alt="<?= e($character->Name) ?>"
                                            class="size-full object-cover" />

                                    </div>

                                </div>

                                <div class="mt-4 w-full min-w-0">

                                    <h3
                                        class="truncate text-sm font-bold text-[#EFE7F7] transition-colors group-hover:text-[#873BEF]"
                                        title="<?= e($character->Name) ?>">

                                        <?= e($character->Name) ?>

                                    </h3>

                                    <p class="mt-2 break-words text-xs font-medium leading-5 text-[#9C82B2]">
                                        <?= e(config('character.classes')[$character->Class]['name']) ?>
                                    </p>

                                </div>

                            </div>

                            <div class="border-t border-[#2E1940] bg-[#20112D] p-3">

                                <a
                                    href="<?= e(to('user.character.profile', [
                                        'name' => $character->Name
                                    ])) ?>"
                                    class="inline-flex min-h-10 w-full items-center justify-center bg-[#6707E7] px-3 py-2.5 text-center text-xs font-bold text-[#17032F] transition-colors hover:bg-[#8637EF]">

                                    Gerenciar Personagem

                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="p-3 sm:p-4">

                    <div class="border border-[#2E1940] bg-[#241432] px-5 py-10 text-center">

                        <h3 class="text-sm font-bold text-[#EFE7F7]">
                            Nenhum personagem encontrado
                        </h3>

                        <p class="mt-3 text-xs leading-6 text-[#9C82B2]">
                            Você ainda não possui personagens vinculados a esta conta.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </section>

    </div>

</section>
