
<?php
$coins = account()->get_coins();
$characters = account()->characters;
?>

<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Minha Conta']) ?>

        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
            Gerencie sua conta, consulte seus saldos e acesse seus personagens.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF]">

            <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                    Configurações da Conta
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#6E7576]">
                    Acesse as opções de gerenciamento da sua conta.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-2 p-3 sm:p-4 lg:grid-cols-4">

                <?php if (config('user.alter_email', true)): ?>

                    <a
                        href="<?= e(to('user.email')) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3 transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]">
                            Alterar Email
                        </span>

                        <span class="mt-1 text-xs leading-5 text-[#6E7576] transition-colors group-hover:text-[#308D91]">
                            Dados de contato
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.alter_password', true)): ?>

                    <a
                        href="<?= e(to('user.password')) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3 transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]">
                            Alterar Senha
                        </span>

                        <span class="mt-1 text-xs leading-5 text-[#6E7576] transition-colors group-hover:text-[#308D91]">
                            Segurança da conta
                        </span>

                    </a>

                <?php endif; ?>

                <?php if (config('user.alter_personalid', true)): ?>

                    <a
                        href="<?= e(to('user.pid')) ?>"
                        class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3 transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] sm:px-4">

                        <span class="break-words text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]">
                            Personal ID
                        </span>

                        <span class="mt-1 text-xs leading-5 text-[#6E7576] transition-colors group-hover:text-[#308D91]">
                            Gerenciar identificação
                        </span>

                    </a>

                <?php endif; ?>

                <a
                    href="<?= e(to('user.tickets.index')) ?>"
                    class="group flex min-h-20 min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] px-3 py-3 transition-colors hover:border-[#34989D] hover:bg-[#EFF4F5] sm:px-4">

                    <span class="break-words text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]">
                        Suporte
                    </span>

                    <span class="mt-1 text-xs leading-5 text-[#6E7576] transition-colors group-hover:text-[#308D91]">
                        Meus atendimentos
                    </span>

                </a>

            </div>

        </section>

        <section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF]">

            <div class="border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                <h2 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                    Minhas Moedas
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#6E7576]">
                    Consulte seus saldos disponíveis.
                </p>

            </div>

            <?php if (count($coins ?? []) > 0): ?>

                <div class="grid grid-cols-2 gap-2 p-3 sm:p-4 md:grid-cols-4">

                    <?php foreach ($coins as $coin): ?>

                        <div class="group flex min-w-0 flex-col justify-center border border-[#DEE5E6] bg-[#EFF3F3] p-3 transition-colors hover:border-[#34989D] hover:bg-[#FFFFFF] sm:p-4">

                            <span class="truncate text-xs font-semibold uppercase tracking-wide text-[#6E7576]"
                                title="<?= e($coin['name']) ?>">
                                <?= e($coin['name']) ?>
                            </span>

                            <span class="mt-3 break-all text-lg font-bold tabular-nums text-[#34989D] sm:text-xl">
                                <?= e($coin['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="p-3 sm:p-4">

                    <div class="border border-[#DEE5E6] bg-[#EFF3F3] px-4 py-8 text-center">

                        <p class="text-xs text-[#6E7576]">
                            Nenhuma moeda configurada.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </section>

        <section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF]">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

                <div class="min-w-0">

                    <?= view('_components.web.sub_title', ['title' => 'Meus Personagens']) ?>

                    <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                        Visualize e gerencie os personagens vinculados à sua conta.
                    </p>

                </div>

                <span class="shrink-0 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2 text-xs font-semibold tabular-nums text-[#34989D]">
                    <?= e(count($characters ?? [])) ?> personagens
                </span>

            </div>

            <?php if (count($characters ?? []) > 0): ?>

                <div class="grid min-w-0 grid-cols-1 gap-3 p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-4">

                    <?php foreach ($characters as $character): ?>

                        <article class="group flex min-w-0 flex-col border border-[#D1D9DA] bg-[#EFF3F3] transition-colors hover:border-[#34989D]">

                            <div class="flex flex-1 flex-col items-center px-4 py-5 text-center">

                                <div class="flex size-24 shrink-0 items-center justify-center border border-[#D7DEDF] bg-[#F4F8F8] p-1 transition-colors group-hover:border-[#34989D]">

                                    <div class="flex size-full items-center justify-center overflow-hidden bg-[#FFFFFF]">

                                        <img
                                            src="<?= e(avatar($character->Avatar)) ?>"
                                            alt="<?= e($character->Name) ?>"
                                            class="size-full object-cover" />

                                    </div>

                                </div>

                                <div class="mt-4 w-full min-w-0">

                                    <h3
                                        class="truncate text-sm font-bold text-[#202525] transition-colors group-hover:text-[#34989D]"
                                        title="<?= e($character->Name) ?>">

                                        <?= e($character->Name) ?>

                                    </h3>

                                    <p class="mt-2 break-words text-xs font-medium leading-5 text-[#6E7576]">
                                        <?= e(config('character.classes')[$character->Class]['name']) ?>
                                    </p>

                                </div>

                            </div>

                            <div class="border-t border-[#DEE5E6] bg-[#F4F8F8] p-3">

                                <a
                                    href="<?= e(to('user.character.profile', [
                                        'name' => $character->Name
                                    ])) ?>"
                                    class="inline-flex min-h-10 w-full items-center justify-center bg-[#CA3558] px-3 py-2.5 text-center text-xs font-bold text-[#FFFFFF] transition-colors hover:bg-[#C94362]">

                                    Gerenciar Personagem

                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="p-3 sm:p-4">

                    <div class="border border-[#DEE5E6] bg-[#EFF3F3] px-5 py-10 text-center">

                        <h3 class="text-sm font-bold text-[#202525]">
                            Nenhum personagem encontrado
                        </h3>

                        <p class="mt-3 text-xs leading-6 text-[#6E7576]">
                            Você ainda não possui personagens vinculados a esta conta.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </section>

    </div>

</section>
