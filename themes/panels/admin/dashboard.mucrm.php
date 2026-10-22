<div class="space-y-6 font-sans">

    <div class="flex flex-col gap-4 border-b border-[#E8E8EB] pb-5 sm:flex-row sm:items-end sm:justify-between">

        <div class="min-w-0">

            <?= view('panels.admin._components.title', [
                'title' => 'Dashboard'
            ]) ?>

            <p class="mt-2 text-sm leading-6 text-[#85858F]">
                Acompanhe os principais indicadores e gerencie seu servidor em um só lugar.
            </p>

        </div>

        <div
            class="inline-flex shrink-0 items-center gap-2 self-start rounded-lg border border-[#E8E8EB] bg-white px-3 py-2 sm:self-auto">

            <span class="size-2 rounded-full bg-[#F97316]"></span>

            <span class="text-xs font-semibold text-[#52525B]">
                Visão geral
            </span>

        </div>

    </div>

    <?= view('panels.admin._components.alert-message') ?>

    <section class="space-y-4">

        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>

                <h2 class="text-sm font-bold text-[#18181B]">
                    Visão geral do servidor
                </h2>

                <p class="mt-1 text-xs text-[#92929C]">
                    Principais indicadores do ambiente.
                </p>

            </div>

        </div>

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

            <div
                class="group relative flex min-h-48 flex-col justify-between overflow-hidden rounded-xl border border-[#E8E8EB] bg-white p-5 transition-colors hover:border-[#D4D4D8]">

                <div class="flex items-start justify-between gap-3">

                    <div
                        class="flex size-11 items-center justify-center rounded-lg bg-[#F4F4F5] text-[#52525B] transition-colors group-hover:bg-[#FFF0E6] group-hover:text-[#F97316]">

                        <i data-lucide="users" class="size-5"></i>

                    </div>

                    <span class="rounded-md bg-[#F4F4F5] px-2.5 py-1 text-xs font-medium text-[#92929C]">
                        Contas
                    </span>

                </div>

                <div class="mt-6">

                    <p class="text-sm font-medium text-[#71717A]">
                        Contas registradas
                    </p>

                    <p class="mt-2 text-4xl font-bold tabular-nums tracking-tight text-[#18181B]">
                        <?= e(number_format((int) $totalAccounts, 0, ',', '.')) ?>
                    </p>

                </div>

            </div>

            <div
                class="group relative flex min-h-48 flex-col justify-between overflow-hidden rounded-xl border border-[#E8E8EB] bg-white p-5 transition-colors hover:border-[#D4D4D8]">

                <div class="flex items-start justify-between gap-3">

                    <div
                        class="flex size-11 items-center justify-center rounded-lg bg-[#F4F4F5] text-[#52525B] transition-colors group-hover:bg-[#FFF0E6] group-hover:text-[#F97316]">

                        <i data-lucide="swords" class="size-5"></i>

                    </div>

                    <span class="rounded-md bg-[#F4F4F5] px-2.5 py-1 text-xs font-medium text-[#92929C]">
                        Personagens
                    </span>

                </div>

                <div class="mt-6">

                    <p class="text-sm font-medium text-[#71717A]">
                        Personagens criados
                    </p>

                    <p class="mt-2 text-4xl font-bold tabular-nums tracking-tight text-[#18181B]">
                        <?= e(number_format((int) $totalCharacters, 0, ',', '.')) ?>
                    </p>

                </div>

            </div>

            <div
                class="relative flex min-h-48 flex-col justify-between overflow-hidden rounded-xl border border-[#27272A] bg-[#18181B] p-5 md:col-span-2 xl:col-span-1">

                <div class="flex items-start justify-between gap-3">

                    <div
                        class="flex size-11 items-center justify-center rounded-lg border border-white/10 bg-white/10 text-white">

                        <i data-lucide="globe" class="size-5"></i>

                    </div>

                    <div class="flex items-center gap-2 rounded-md border border-white/10 bg-white/5 px-2.5 py-1.5">

                        <span class="size-2 rounded-full bg-[#F97316]"></span>

                        <span class="text-xs font-semibold text-[#D4D4D8]">
                            Jogando agora
                        </span>

                    </div>

                </div>

                <div class="mt-6">

                    <p class="text-sm font-medium text-[#A1A1AA]">
                        Jogadores online
                    </p>

                    <div class="mt-2 flex items-end justify-between gap-3">

                        <p class="text-4xl font-bold tabular-nums tracking-tight text-white">
                            <?= e(number_format((int) $playersOnline, 0, ',', '.')) ?>
                        </p>

                        <a href="<?= e(to('admin.players.online')) ?>"
                            class="text-xs font-semibold text-[#FB923C] transition-colors hover:text-[#FDBA74]">

                            Ver jogadores

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <div class="grid grid-cols-1 items-start gap-4 xl:grid-cols-12">

        <section class="overflow-hidden rounded-xl border border-[#E8E8EB] bg-white xl:col-span-7">

            <div class="border-b border-[#F0F0F2] px-5 py-4">

                <h2 class="text-sm font-bold text-[#18181B]">
                    Acesso rápido
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#92929C]">
                    Acesse as principais áreas de gerenciamento.
                </p>

            </div>

            <div class="grid grid-cols-1 gap-3 p-4 sm:grid-cols-2">

                <a href="<?= e(to('admin.accounts')) ?>"
                    class="group flex min-h-24 items-start gap-3 rounded-lg border border-[#ECECEF] bg-[#FAFAFB] p-4 transition-colors hover:border-[#FBC9AA] hover:bg-[#FFF9F5]">

                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-[#E8E8EB] bg-white text-[#52525B] transition-colors group-hover:border-[#FED7AA] group-hover:text-[#F97316]">

                        <i data-lucide="users" class="size-4"></i>

                    </div>

                    <div class="min-w-0 flex-1">

                        <h3 class="text-sm font-bold text-[#27272A]">
                            Gerenciar contas
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-[#92929C]">
                            Consulte e administre as contas.
                        </p>

                    </div>

                </a>

                <a href="<?= e(to('admin.characters')) ?>"
                    class="group flex min-h-24 items-start gap-3 rounded-lg border border-[#ECECEF] bg-[#FAFAFB] p-4 transition-colors hover:border-[#FBC9AA] hover:bg-[#FFF9F5]">

                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-[#E8E8EB] bg-white text-[#52525B] transition-colors group-hover:border-[#FED7AA] group-hover:text-[#F97316]">

                        <i data-lucide="swords" class="size-4"></i>

                    </div>

                    <div class="min-w-0 flex-1">

                        <h3 class="text-sm font-bold text-[#27272A]">
                            Personagens
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-[#92929C]">
                            Consulte os personagens do jogo.
                        </p>

                    </div>

                </a>

                <a href="<?= e(to('admin.tickets.index')) ?>"
                    class="group flex min-h-24 items-start gap-3 rounded-lg border border-[#ECECEF] bg-[#FAFAFB] p-4 transition-colors hover:border-[#FBC9AA] hover:bg-[#FFF9F5]">

                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-[#E8E8EB] bg-white text-[#52525B] transition-colors group-hover:border-[#FED7AA] group-hover:text-[#F97316]">

                        <i data-lucide="headset" class="size-4"></i>

                    </div>

                    <div class="min-w-0 flex-1">

                        <h3 class="text-sm font-bold text-[#27272A]">
                            Suporte
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-[#92929C]">
                            Acompanhe os chamados dos jogadores.
                        </p>

                    </div>

                </a>

                <a href="<?= e(to('admin.config.website')) ?>"
                    class="group flex min-h-24 items-start gap-3 rounded-lg border border-[#ECECEF] bg-[#FAFAFB] p-4 transition-colors hover:border-[#FBC9AA] hover:bg-[#FFF9F5]">

                    <div
                        class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-[#E8E8EB] bg-white text-[#52525B] transition-colors group-hover:border-[#FED7AA] group-hover:text-[#F97316]">

                        <i data-lucide="settings" class="size-4"></i>

                    </div>

                    <div class="min-w-0 flex-1">

                        <h3 class="text-sm font-bold text-[#27272A]">
                            Configurações
                        </h3>

                        <p class="mt-1 text-xs leading-5 text-[#92929C]">
                            Ajuste as configurações do site.
                        </p>

                    </div>

                </a>

            </div>

        </section>

        <section class="overflow-hidden rounded-xl border border-[#E8E8EB] bg-white xl:col-span-5">

            <div class="border-b border-[#F0F0F2] px-5 py-4">

                <h2 class="text-sm font-bold text-[#18181B]">
                    Operação e segurança
                </h2>

                <p class="mt-1 text-xs leading-5 text-[#92929C]">
                    Indicadores de contas e personagens.
                </p>

            </div>

            <div class="divide-y divide-[#F0F0F2]">

                <div class="flex items-center justify-between gap-4 px-5 py-4">

                    <div class="flex min-w-0 items-center gap-3">

                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#FFF3E9] text-[#EA580C]">

                            <i data-lucide="crown" class="size-4"></i>

                        </div>

                        <div class="min-w-0">

                            <p class="text-sm font-semibold text-[#27272A]">
                                Contas VIP
                            </p>

                            <p class="mt-0.5 text-xs text-[#92929C]">
                                Premium
                            </p>

                        </div>

                    </div>

                    <span class="text-2xl font-bold tabular-nums tracking-tight text-[#18181B]">
                        <?= e(number_format((int) $totalAccountsVip, 0, ',', '.')) ?>
                    </span>

                </div>

                <div class="flex items-center justify-between gap-4 px-5 py-4">

                    <div class="flex min-w-0 items-center gap-3">

                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#F4F4F5] text-[#52525B]">

                            <i data-lucide="shield-off" class="size-4"></i>

                        </div>

                        <div class="min-w-0">

                            <p class="text-sm font-semibold text-[#27272A]">
                                Contas banidas
                            </p>

                            <p class="mt-0.5 text-xs text-[#92929C]">
                                Restrições de contas
                            </p>

                        </div>

                    </div>

                    <span class="text-2xl font-bold tabular-nums tracking-tight text-[#18181B]">
                        <?= e(number_format((int) $totalAccountsBlocked, 0, ',', '.')) ?>
                    </span>

                </div>

                <div class="flex items-center justify-between gap-4 px-5 py-4">

                    <div class="flex min-w-0 items-center gap-3">

                        <div
                            class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#F4F4F5] text-[#52525B]">

                            <i data-lucide="user-minus" class="size-4"></i>

                        </div>

                        <div class="min-w-0">

                            <p class="text-sm font-semibold text-[#27272A]">
                                Personagens banidos
                            </p>

                            <p class="mt-0.5 text-xs text-[#92929C]">
                                Restrições de personagens
                            </p>

                        </div>

                    </div>

                    <span class="text-2xl font-bold tabular-nums tracking-tight text-[#18181B]">
                        <?= e(number_format((int) $totalCharactersBlocked, 0, ',', '.')) ?>
                    </span>

                </div>

            </div>

        </section>

    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#E8E8EB] pt-4">

        <p class="text-xs text-[#A1A1AA]">
            MUCRM Game Framework
        </p>

        <a href="<?= e(to('admin.reports')) ?>"
            class="text-xs font-semibold text-[#71717A] transition-colors hover:text-[#F97316]">

            Acessar relatórios

        </a>

    </div>

</div>