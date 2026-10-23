
<?= view('panels.admin._components.title', ['title' => 'Contas']) ?>

<div class="mt-6 space-y-5">

    <?= view('panels.admin._components.alert-message') ?>

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <h2 class="text-sm font-bold text-[#18181B]">
                Gerenciamento de contas
            </h2>

            <p class="mt-1 text-xs leading-5 text-[#92929C]">
                Consulte, edite e controle o acesso das contas cadastradas.
            </p>
        </div>

    </div>

    <form
        action="<?= e(to('admin.accounts')) ?>"
        method="GET"
        class="flex flex-col gap-3 sm:flex-row sm:items-center">

        <div class="relative w-full sm:max-w-md">

            <i
                data-lucide="search"
                class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-[#A1A1AA]">
            </i>

            <input
                type="text"
                name="search"
                value="<?= e(request()->search ?? '') ?>"
                placeholder="Buscar por login ou email..."
                aria-label="Buscar por login ou email"
                class="min-h-11 w-full rounded-lg border border-[#E4E4E7] bg-white py-2.5 pl-10 pr-4 text-sm text-[#18181B] outline-none transition-colors placeholder:text-[#A1A1AA] hover:border-[#C4C4CC] focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/10" />

        </div>

        <button
            type="submit"
            class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg border border-[#18181B] bg-[#18181B] px-6 py-2.5 text-sm font-semibold text-white transition-colors hover:border-[#F97316] hover:bg-[#27272A]">

            Filtrar

        </button>

    </form>

    <section class="overflow-hidden rounded-xl border border-[#E8E8EB] bg-white">

        <div class="flex items-center justify-between gap-3 border-b border-[#E8E8EB] px-5 py-4">

            <div>
                <h3 class="text-sm font-bold text-[#18181B]">
                    Contas cadastradas
                </h3>

                <p class="mt-1 text-xs text-[#92929C]">
                    Lista de contas registradas no servidor.
                </p>
            </div>

        </div>

        <?php if (count($accounts ?? []) > 0): ?>

            <div class="hidden grid-cols-12 items-center gap-4 border-b border-[#F0F0F2] bg-[#FAFAFB] px-5 py-3 lg:grid">

                <div class="col-span-3 text-xs font-semibold text-[#92929C]">
                    Login
                </div>

                <div class="col-span-4 text-xs font-semibold text-[#92929C]">
                    Email
                </div>

                <div class="col-span-3 text-xs font-semibold text-[#92929C]">
                    Situação
                </div>

                <div class="col-span-2 text-right text-xs font-semibold text-[#92929C]">
                    Ações
                </div>

            </div>

            <div class="divide-y divide-[#F0F0F2]">

                <?php foreach ($accounts as $account): ?>

                    <?php $isBlocked = (int) $account->bloc_code === 1; ?>

                    <div class="grid grid-cols-1 gap-4 px-5 py-4 transition-colors hover:bg-[#FAFAFB] sm:grid-cols-2 lg:grid-cols-12 lg:items-center">

                        <div class="min-w-0 lg:col-span-3">

                            <p class="mb-1 text-xs font-medium text-[#92929C] lg:hidden">
                                Login
                            </p>

                            <p class="truncate text-sm font-semibold text-[#18181B]" title="<?= e($account->memb___id) ?>">
                                <?= e($account->memb___id) ?>
                            </p>

                        </div>

                        <div class="min-w-0 lg:col-span-4">

                            <p class="mb-1 text-xs font-medium text-[#92929C] lg:hidden">
                                Email
                            </p>

                            <p class="truncate text-sm text-[#62626D]" title="<?= e($account->mail_addr) ?>">
                                <?= e($account->mail_addr) ?>
                            </p>

                        </div>

                        <div class="flex items-center lg:col-span-3">

                            <?php if ($isBlocked): ?>

                                <span class="inline-flex items-center gap-2 rounded-md border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700">

                                    <span class="size-1.5 rounded-full bg-red-500"></span>

                                    Bloqueada

                                </span>

                            <?php else: ?>

                                <span class="inline-flex items-center gap-2 rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700">

                                    <span class="size-1.5 rounded-full bg-emerald-500"></span>

                                    Ativa

                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="flex items-center gap-2 sm:justify-end lg:col-span-2">

                            <form
                                action="<?= e(to('admin.accounts.toggle_block', ['account' => $account->memb___id])) ?>"
                                method="POST"
                                class="m-0">

                                <?= csrf() ?>
                                <?= method('PATCH') ?>

                                <button
                                    type="submit"
                                    aria-label="<?= e(($isBlocked ? 'Desbloquear' : 'Bloquear') . ' conta ' . $account->memb___id) ?>"
                                    title="<?= e($isBlocked ? 'Desbloquear conta' : 'Bloquear conta') ?>"
                                    class="group/btn relative inline-flex min-h-9 cursor-pointer items-center justify-center gap-2 rounded-lg border px-3 py-2 text-xs font-semibold transition-colors <?= $isBlocked
                                        ? 'border-emerald-200 bg-emerald-50 text-emerald-700 hover:border-emerald-300 hover:bg-emerald-100'
                                        : 'border-[#E4E4E7] bg-white text-[#62626D] hover:border-red-200 hover:bg-red-50 hover:text-red-700' ?>">

                                    <?= $isBlocked ? 'Desbloquear' : 'Bloquear' ?>

                                </button>

                            </form>

                            <a
                                href="<?= e(to('admin.accounts.edit', ['account' => $account->memb___id])) ?>"
                                title="Editar conta"
                                aria-label="<?= e('Editar conta ' . $account->memb___id) ?>"
                                class="inline-flex size-9 shrink-0 items-center justify-center rounded-lg border border-[#E4E4E7] bg-white text-[#62626D] transition-colors hover:border-[#F97316] hover:bg-[#FFF7ED] hover:text-[#F97316]">

                                <i data-lucide="pencil" class="size-4"></i>

                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="flex flex-col items-center justify-center px-5 py-16 text-center sm:py-20">

                <div class="mb-4 flex size-14 items-center justify-center rounded-xl border border-[#E8E8EB] bg-[#F4F4F5] text-[#A1A1AA]">

                    <i data-lucide="user-x" class="size-6"></i>

                </div>

                <h3 class="text-sm font-bold text-[#27272A]">
                    Nenhuma conta encontrada
                </h3>

                <p class="mt-2 max-w-sm text-sm leading-6 text-[#92929C]">
                    Não encontramos contas para esta consulta.
                </p>

                <?php if (request()->search): ?>

                    <a
                        href="<?= e(to('admin.accounts')) ?>"
                        class="mt-5 inline-flex min-h-10 items-center justify-center rounded-lg border border-[#E4E4E7] bg-white px-4 py-2 text-xs font-semibold text-[#52525B] transition-colors hover:border-[#F97316] hover:text-[#F97316]">

                        Limpar busca

                    </a>

                <?php endif; ?>

            </div>

        <?php endif; ?>

    </section>

    <?php if (count($accounts ?? []) > 0): ?>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <p class="text-xs text-[#92929C]">
                Gerenciamento de contas do servidor
            </p>

            <div>
                <?= $accounts->links() ?>
            </div>

        </div>

    <?php endif; ?>

</div>
