<?php
$accountMenu = [
    ['label' => 'Minha Conta', 'route' => 'user.panel', 'icon' => 'user-round'],
];

if (config('user.exchange.active')) {
    $accountMenu[] = ['label' => 'Troca de Moedas', 'route' => 'plugins.coin.index', 'icon' => 'refresh-cw'];
}

if (config('app.plugins.market_character.active')) {
    $accountMenu[] = ['label' => 'Vender Personagem', 'route' => 'plugins.market.character.index', 'icon' => 'users'];
}

if (config('app.plugins.market_items.active')) {
    $accountMenu[] = ['label' => 'Mercado de Itens', 'route' => 'plugins.market.item.index', 'icon' => 'store'];
}

if (config('app.plugins.recycle.active')) {
    $accountMenu[] = ['label' => 'Reciclar Itens', 'route' => 'plugins.recycle.index', 'icon' => 'recycle'];
}

$serverInfo = [
    ['label' => 'Nome', 'value' => config('app.server.name')],
    ['label' => 'Versão', 'value' => config('app.server.version')],
    ['label' => 'Experiência', 'value' => config('app.server.experience')],
    ['label' => 'Drop', 'value' => config('app.server.bug_bless')],
    ['label' => 'Máx. Level', 'value' => config('app.server.max_level')],
    ['label' => 'Máx. Pontos', 'value' => number_format((float) config('app.server.max_points'), 0, ',', '.')],
    ['label' => 'Tipo de Reset', 'value' => config('app.server.type_reset')],
];
?>

<aside class="w-full max-w-72 shrink-0 space-y-3 font-sans text-[#E8DAC8] select-none">

    <section class="overflow-hidden border border-[#493327] bg-[#14100E]/95 shadow-[0_14px_30px_rgba(0,0,0,0.2)]">
        <div class="flex items-center gap-2.5 border-b border-[#493327] bg-gradient-to-r from-[#302015] via-[#211711] to-[#17110E] px-4 py-3">
            <span class="h-4 w-[2px] bg-[#C28A4A]"></span>
            <h2 class="text-xs font-bold uppercase tracking-[0.13em] text-[#F0DFCB]">Painel de Controle</h2>
        </div>

        <?php if (logged()): ?>
            <div class="p-3">
                <div class="flex min-w-0 items-center gap-3 border border-[#4A3224] bg-[#241811] p-3">
                    <div class="flex size-10 shrink-0 items-center justify-center border border-[#76502D] bg-[#332317] text-[#D8A76D]">
                        <i data-lucide="user-round" class="size-5"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-[#A99480]">Bem-vindo de volta</p>
                        <p class="truncate text-sm font-bold text-[#F0E0CC]" title="<?= e(account()->memb_name) ?>">
                            <?= e(account()->memb_name) ?>
                        </p>
                    </div>
                </div>

                <div class="mt-3 divide-y divide-[#34271F] border border-[#34271F] bg-[#19130F] px-3">
                    <div class="flex items-center justify-between gap-2 py-2.5 text-xs">
                        <span class="text-[#A99480]">Plano</span>
                        <span class="text-right text-xs font-bold uppercase tracking-wide text-[#E0AD6D]">
                            <?= e(config('app.vip.types')[account()->account_plan()]) ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-2 py-2.5 text-xs">
                        <span class="text-[#A99480]">Expira em</span>
                        <span class="text-right font-semibold text-[#E7D7C3]">
                            <?= e(account()->AccountExpireDate->to_date_br()) ?>
                        </span>
                    </div>
                    <?php foreach (account()->get_coins() as $coin): ?>
                        <div class="flex items-center justify-between gap-2 py-2.5 text-xs">
                            <span class="min-w-0 truncate text-[#A99480]" title="<?= e($coin['name']) ?>">
                                <?= e($coin['name']) ?>
                            </span>
                            <span class="shrink-0 font-semibold tabular-nums text-[#E7D7C3]">
                                <?= e($coin['value']) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <p class="mb-2 mt-4 px-1 text-xs font-bold uppercase tracking-[0.18em] text-[#9E7953]">
                    Gerenciar conta
                </p>

                <nav class="space-y-1" aria-label="Opções da conta">
                    <?php foreach ($accountMenu as $item): ?>
                        <?php $active = to($item['route'])->is_route(); ?>
                        <a href="<?= e(to($item['route'])) ?>"
                            <?= $active ? 'aria-current="page"' : '' ?>
                            class="group flex min-h-10 items-center justify-between gap-2 border-l-2 px-3 py-2.5 transition-colors duration-200
                            <?= $active
                                ? 'border-[#C28A4A] bg-[#302116] text-[#F0C38A]'
                                : 'border-transparent text-[#BAA998] hover:border-[#896039] hover:bg-[#241A14] hover:text-[#F0D5B2]' ?>">
                            <span class="flex min-w-0 items-center gap-2.5">
                                <i data-lucide="<?= e($item['icon']) ?>" class="size-3.5 shrink-0 opacity-75"></i>
                                <span class="text-xs font-semibold"><?= e($item['label']) ?></span>
                            </span>
                            <i data-lucide="chevron-right" class="size-3.5 shrink-0 text-[#83634B] transition-transform group-hover:translate-x-0.5"></i>
                        </a>
                    <?php endforeach; ?>

                    <div class="!mt-3 border-t border-[#3C2B20] pt-2">
                        <a href="<?= e(to('user.logout')) ?>"
                            class="group flex min-h-10 items-center justify-between gap-2 border-l-2 border-transparent px-3 py-2.5 text-[#A9978B] transition-colors hover:border-[#A4544A] hover:bg-[#331C19] hover:text-[#E6A199]">
                            <span class="flex items-center gap-2.5">
                                <i data-lucide="log-out" class="size-3.5"></i>
                                <span class="text-xs font-semibold">Sair da Conta</span>
                            </span>
                            <i data-lucide="chevron-right" class="size-3.5 text-[#83634B]"></i>
                        </a>
                    </div>
                </nav>
            </div>
        <?php else: ?>
            <div class="p-4">
                <p class="mb-4 text-xs leading-5 text-[#A99480]">
                    Acesse sua conta para gerenciar seu personagem e acompanhar sua jornada.
                </p>

                <form action="<?= e(to('user.auth')) ?>" method="POST" class="space-y-3">
                    <?= csrf() ?>
                    <?= view('_components.web.alert-message') ?>

                    <div class="space-y-1.5">
                        <label for="username" class="block text-xs font-bold uppercase tracking-[0.12em] text-[#C7B39D]">
                            Usuário
                        </label>
                        <div class="group relative">
                            <i data-lucide="user-round" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#80634C] transition-colors group-focus-within:text-[#C28A4A]"></i>
                            <input type="text" name="username" id="username" placeholder="Seu login"
                                autocomplete="username" required
                                class="h-10 w-full border border-[#463125] bg-[#1D1611] py-2 pl-10 pr-3 text-xs text-[#F2E4D2] outline-none transition-colors placeholder:text-[#796556] focus:border-[#B67A3C] focus:bg-[#241A13]" />
                        </div>
                        <?= view('_components.web.input-error', ['name' => 'username']) ?>
                    </div>

                    <div class="space-y-1.5">
                        <label for="password" class="block text-xs font-bold uppercase tracking-[0.12em] text-[#C7B39D]">
                            Senha
                        </label>
                        <div class="group relative">
                            <i data-lucide="lock-keyhole" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#80634C] transition-colors group-focus-within:text-[#C28A4A]"></i>
                            <input type="password" name="upassword" id="password" placeholder="Sua senha"
                                autocomplete="current-password" required
                                class="h-10 w-full border border-[#463125] bg-[#1D1611] py-2 pl-10 pr-3 text-xs text-[#F2E4D2] outline-none transition-colors placeholder:text-[#796556] focus:border-[#B67A3C] focus:bg-[#241A13]" />
                        </div>
                        <?= view('_components.web.input-error', ['name' => 'upassword']) ?>
                    </div>

                    <div class="pt-1 [&_button]:min-h-10 [&_button]:w-full [&_button]:rounded-none [&_button]:border [&_button]:border-[#C28A4A] [&_button]:bg-[#A66D35] [&_button]:text-[#FFF2E0] [&_button]:hover:bg-[#BA8044]">
                        <?= view('_components.web.button-submit', ['title' => 'Entrar']) ?>
                    </div>

                    <div class="flex items-center justify-between gap-2 border-t border-[#3C2B20] pt-3">
                        <a href="<?= e(to('register')) ?>"
                            class="text-xs font-bold uppercase tracking-[0.08em] text-[#D9A566] transition-colors hover:text-[#F1CB97]">
                            Criar conta
                        </a>
                        <a href="<?= e(to('recover.password')) ?>"
                            class="text-xs font-medium text-[#AD9985] transition-colors hover:text-[#F1CB97]">
                            Esqueceu a senha?
                        </a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </section>
    <section class="overflow-hidden border border-[#493327] bg-[#14100E]/95 shadow-[0_14px_30px_rgba(0,0,0,0.2)]">
        <div class="flex items-center gap-2.5 border-b border-[#493327] bg-gradient-to-r from-[#302015] via-[#211711] to-[#17110E] px-4 py-3">
            <span class="h-4 w-[2px] bg-[#C28A4A]"></span>
            <h2 class="text-xs font-bold uppercase tracking-[0.13em] text-[#F0DFCB]">Servidor</h2>
        </div>

        <div class="p-3">
            <div class="divide-y divide-[#34271F] border border-[#34271F] bg-[#19130F] px-3">
                <?php foreach ($serverInfo as $info): ?>
                    <div class="flex items-center justify-between gap-3 py-2.5 text-xs">
                        <span class="shrink-0 text-[#A99480]"><?= e($info['label']) ?></span>
                        <span class="min-w-0 break-words text-right font-semibold text-[#E8DAC8]">
                            <?= e($info['value']) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mb-2 mt-4 flex items-center justify-between px-1">
                <h3 class="text-xs font-bold uppercase tracking-[0.15em] text-[#C99A62]">
                    Jogadores Online
                </h3>
                <i data-lucide="users-round" class="size-3.5 text-[#9F774E]"></i>
            </div>

            <div class="space-y-1.5">
                <?php foreach (get_accounts_online() as $server => $total): ?>
                    <div class="flex items-center justify-between gap-2 border border-[#3C2A20] bg-[#211711] px-3 py-2.5 text-xs">
                        <span class="flex min-w-0 items-center gap-2 text-[#C8B8A6]">
                            <span class="size-1.5 shrink-0 bg-[#C28A4A]"></span>
                            <span class="truncate" title="<?= e($server) ?>"><?= e($server) ?></span>
                        </span>
                        <span class="shrink-0 font-bold tabular-nums text-[#F0C38A]">
                            <?= e($total) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="overflow-hidden border border-[#493327] bg-[#14100E]/95 shadow-[0_14px_30px_rgba(0,0,0,0.2)]">
        <div class="flex items-center gap-2.5 border-b border-[#493327] bg-gradient-to-r from-[#302015] via-[#211711] to-[#17110E] px-4 py-3">
            <span class="h-4 w-[2px] bg-[#C28A4A]"></span>
            <h2 class="text-xs font-bold uppercase tracking-[0.13em] text-[#F0DFCB]">Equipe</h2>
        </div>

        <div class="space-y-1.5 p-3">
            <?php $staffs = get_staffs(); ?>

            <?php if (!empty($staffs)): ?>
                <?php foreach ($staffs as $staff): ?>
                    <?php $isOnline = strtolower((string) $staff['status']) === 'online'; ?>
                    <div class="flex items-center justify-between gap-2 border border-[#3C2A20] bg-[#211711] px-3 py-2.5 text-xs">
                        <span class="min-w-0 truncate font-semibold text-[#DCCBB9]" title="<?= e($staff['name']) ?>">
                            <?= e($staff['name']) ?>
                        </span>
                        <span class="flex shrink-0 items-center gap-1.5 text-xs font-semibold <?= $isOnline ? 'text-[#7EC8A0]' : 'text-[#D78C80]' ?>">
                            <span class="size-1.5 rounded-full <?= $isOnline ? 'bg-[#7EC8A0]' : 'bg-[#D78C80]' ?>"></span>
                            <?= e(ucfirst($staff['status'])) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="border border-[#3C2A20] bg-[#211711] px-3 py-4 text-center text-xs text-[#9E8976]">
                    Nenhum membro ativo
                </p>
            <?php endif; ?>
        </div>
    </section>

    <div x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)"
        x-init="start()" class="space-y-3">

        <section class="overflow-hidden border border-[#493327] bg-[#14100E]/95 shadow-[0_14px_30px_rgba(0,0,0,0.2)]">
            <div class="flex items-center gap-2.5 border-b border-[#493327] bg-gradient-to-r from-[#302015] via-[#211711] to-[#17110E] px-4 py-3">
                <span class="h-4 w-[2px] bg-[#C28A4A]"></span>
                <h2 class="text-xs font-bold uppercase tracking-[0.13em] text-[#F0DFCB]">Eventos Diários</h2>
            </div>

            <div class="space-y-1.5 p-3">
                <template x-for="event in dailyList" :key="event.name">
                    <div class="flex min-h-11 items-center justify-between gap-2 border border-[#3C2A20] bg-[#211711] px-3 py-2.5 text-xs transition-colors"
                        :class="event.diff <= 60 ? 'border-[#76502D] bg-[#2B1D13]' : ''">
                        <span x-text="event.name" class="min-w-0 truncate text-xs font-semibold uppercase tracking-[0.03em] text-[#C8B8A6]"></span>
                        <span x-text="event.countdown" class="shrink-0 font-bold tabular-nums"
                            :class="event.diff <= 60 ? 'text-[#EDB876]' : 'text-[#E8DAC8]'"></span>
                    </div>
                </template>
                <p x-show="dailyList.length === 0" class="py-3 text-center text-xs text-[#A99480]">
                    Nenhum evento diário configurado
                </p>
            </div>
        </section>

        <section class="overflow-hidden border border-[#493327] bg-[#14100E]/95 shadow-[0_14px_30px_rgba(0,0,0,0.2)]">
            <div class="flex items-center gap-2.5 border-b border-[#493327] bg-gradient-to-r from-[#302015] via-[#211711] to-[#17110E] px-4 py-3">
                <span class="h-4 w-[2px] bg-[#C28A4A]"></span>
                <h2 class="text-xs font-bold uppercase tracking-[0.13em] text-[#F0DFCB]">Eventos Semanais</h2>
            </div>

            <div class="space-y-1.5 p-3">
                <template x-for="event in weeklyList" :key="event.name">
                    <div class="flex min-h-11 items-center justify-between gap-2 border border-[#3C2A20] bg-[#211711] px-3 py-2.5 text-xs transition-colors"
                        :class="event.diff <= 60 ? 'border-[#76502D] bg-[#2B1D13]' : ''">
                        <div class="min-w-0">
                            <p x-text="event.name" class="truncate text-xs font-semibold uppercase tracking-[0.03em] text-[#C8B8A6]"></p>
                            <p x-text="event.dayName" class="mt-1 truncate text-xs text-[#917B68]"></p>
                        </div>
                        <span x-text="event.countdown" class="shrink-0 font-bold tabular-nums"
                            :class="event.diff <= 60 ? 'text-[#EDB876]' : 'text-[#E8DAC8]'"></span>
                    </div>
                </template>
                <p x-show="weeklyList.length === 0" class="py-3 text-center text-xs text-[#A99480]">
                    Nenhum evento semanal configurado
                </p>
            </div>
        </section>
    </div>
</aside>