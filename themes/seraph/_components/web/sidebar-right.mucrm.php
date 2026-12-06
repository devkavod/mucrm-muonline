<?php
$accountMenu = [
    ['label' => 'Minha Conta', 'route' => 'user.panel'],
];

if (config('user.exchange.active')) {
    $accountMenu[] = ['label' => 'Troca de Moedas', 'route' => 'plugins.coin.index'];
}

if (config('app.plugins.market_character.active')) {
    $accountMenu[] = ['label' => 'Vender Personagem', 'route' => 'plugins.market.character.index'];
}

if (config('app.plugins.market_items.active')) {
    $accountMenu[] = ['label' => 'Mercado de Itens', 'route' => 'plugins.market.item.index'];
}

if (config('app.plugins.recycle.active')) {
    $accountMenu[] = ['label' => 'Reciclar Itens', 'route' => 'plugins.recycle.index'];
}

if (config('app.plugins.auction.active')) {
    $accountMenu[] = ['label' => 'Leilões', 'route' => 'plugins.auction'];
}

$accountMenu[] = ['label' => 'Meus Prêmios', 'route' => 'plugins.prizes'];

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

<div class="w-full min-w-0 space-y-4 text-[#C9D3E0]">

    <section class="relative border border-[#243041] bg-[#121821] p-3">

        <h2 class="mb-5 text-base font-bold uppercase text-[#8A97AA]">
            <?= logged() ? 'Minha Conta' : 'Login' ?>
        </h2>

        <?php if (logged()): ?>

            <div class="space-y-4">

                <div class="border border-[#202B3A] bg-[#19212D] p-3">

                    <p class="text-xs text-[#7F8C9F]">
                        Bem-vindo de volta,
                    </p>

                    <p class="mt-1 truncate text-sm font-bold text-[#E8EEF6]">
                        <?= e(account()->memb_name) ?>
                    </p>

                </div>

                <div class="space-y-1">

                    <div class="flex items-center justify-between gap-3 bg-[#19212D] px-2 py-2">

                        <span class="text-xs text-[#C9D3E0]">
                            Plano atual
                        </span>

                        <span class="text-xs font-semibold text-[#E8EEF6]">
                            <?= e(config('app.vip.types')[account()->account_plan()] ?? 'Padrão') ?>
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-3 bg-[#19212D] px-2 py-2">

                        <span class="text-xs text-[#C9D3E0]">
                            Expira em
                        </span>

                        <span class="text-xs font-semibold text-[#E8EEF6]">
                            <?= e(account()->AccountExpireDate->to_date_br()) ?>
                        </span>

                    </div>

                    <?php foreach (account()->get_coins() as $coin): ?>

                        <div class="flex items-center justify-between gap-3 bg-[#19212D] px-2 py-2">

                            <span class="min-w-0 truncate text-xs text-[#C9D3E0]">
                                <?= e($coin['name']) ?>
                            </span>

                            <span class="shrink-0 text-xs font-semibold text-[#E8EEF6]">
                                <?= e($coin['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="space-y-1">

                    <h3 class="pb-2 text-xs font-bold uppercase text-[#8A97AA]">
                        Gerenciar conta
                    </h3>

                    <?php foreach ($accountMenu as $item): ?>

                        <?php $active = to($item['route'])->is_route(); ?>

                        <a href="<?= e(to($item['route'])) ?>"
                            <?= $active ? 'aria-current="page"' : '' ?>
                            class="flex min-h-10 items-center justify-between bg-[#19212D] px-3 py-2 text-xs font-semibold transition-colors <?= $active ? 'text-[#38D3F2]' : 'text-[#C9D3E0] hover:bg-[#1E2836] hover:text-[#E8EEF6]' ?>">

                            <span><?= e($item['label']) ?></span>

                        </a>

                    <?php endforeach; ?>

                </div>

                <a href="<?= e(to('user.logout')) ?>"
                    class="flex min-h-11 w-full items-center justify-center bg-[#6A2525] px-4 py-3 text-sm font-bold uppercase text-white transition-colors hover:bg-[#953131]">
                    Sair da conta
                </a>

            </div>

        <?php else: ?>

            <form action="<?= e(to('user.auth')) ?>" method="POST" class="space-y-3">

                <?= csrf() ?>

                <?= view('_components.web.alert-message') ?>

                <div>

                    <label for="username" class="sr-only">
                        Usuário
                    </label>

                    <input
                        type="text"
                        name="username"
                        id="username"
                        placeholder="Usuário"
                        autocomplete="username"
                        required
                        class="h-11 w-full min-w-0 rounded-none border border-[#2E3B50] bg-[#0B1017] px-3 text-sm text-[#E8EEF6] outline-none transition-colors placeholder:text-[#5F6C7F] focus:border-[#38D3F2]" />

                    <?= view('_components.web.input-error', ['name' => 'username']) ?>

                </div>

                <div class="text-right">

                    <a href="<?= e(to('recover.password')) ?>"
                        class="text-xs font-bold uppercase text-[#BAC6D5] transition-colors hover:text-[#38D3F2]">
                        Esqueceu sua senha?
                    </a>

                </div>

                <div>

                    <label for="password" class="sr-only">
                        Senha
                    </label>

                    <input
                        type="password"
                        name="upassword"
                        id="password"
                        placeholder="Senha"
                        autocomplete="current-password"
                        required
                        class="h-11 w-full min-w-0 rounded-none border border-[#2E3B50] bg-[#0B1017] px-3 text-sm text-[#E8EEF6] outline-none transition-colors placeholder:text-[#5F6C7F] focus:border-[#38D3F2]" />

                    <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                </div>

                <div class="[&_button]:!w-full">

                    <?= view('_components.web.button-submit', ['title' => 'Login']) ?>

                </div>

                <div class="border-t border-[#1F2937] pt-3 text-center">

                    <span class="text-xs text-[#7F8C9F]">
                        Ainda não possui uma conta?
                    </span>

                    <a href="<?= e(to('register')) ?>"
                        class="mt-2 block bg-[#1E2836] px-3 py-3 text-xs font-bold uppercase text-[#BAC6D5] transition-colors hover:bg-[#243042] hover:text-[#E8EEF6]">
                        Criar conta
                    </a>

                </div>

            </form>

        <?php endif; ?>

    </section>

    <section class="border border-[#243041] bg-[#121821] p-3">

        <h2 class="mb-5 text-base font-bold uppercase text-[#8A97AA]">
            Servidor
        </h2>

        <div class="space-y-1">

            <?php foreach ($serverInfo as $info): ?>

                <div class="flex min-h-7 items-center justify-between gap-3 bg-[#19212D] px-2 py-1.5">

                    <span class="min-w-0 text-xs text-[#C9D3E0]">
                        <?= e($info['label']) ?>
                    </span>

                    <span class="min-w-0 break-words text-right text-xs font-semibold text-[#E8EEF6]">
                        <?= e($info['value']) ?>
                    </span>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="mt-4 border-t border-[#1F2937] pt-4">

            <h3 class="mb-3 text-sm font-bold uppercase text-[#8A97AA]">
                Jogadores online
            </h3>

            <div class="space-y-1">

                <?php foreach (get_accounts_online() as $server => $total): ?>

                    <div class="flex min-h-8 items-center justify-between gap-3 bg-[#19212D] px-2 py-2">

                        <span class="min-w-0 truncate text-xs text-[#C9D3E0]" title="<?= e($server) ?>">
                            <?= e($server) ?>
                        </span>

                        <span class="shrink-0 text-xs font-bold text-[#4CD07A]">
                            <?= e($total) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <section class="border border-[#243041] bg-[#121821] p-3">

        <h2 class="mb-5 text-base font-bold uppercase text-[#8A97AA]">
            Equipe
        </h2>

        <?php $staffs = get_staffs(); ?>

        <?php if (!empty($staffs)): ?>

            <div class="space-y-1">

                <?php foreach ($staffs as $staff): ?>

                    <?php $isOnline = strtolower((string) $staff['status']) === 'online'; ?>

                    <div class="flex min-h-8 items-center justify-between gap-3 bg-[#19212D] px-2 py-2">

                        <span class="min-w-0 truncate text-xs text-[#C9D3E0]" title="<?= e($staff['name']) ?>">
                            <?= e($staff['name']) ?>
                        </span>

                        <span class="shrink-0 text-xs font-medium <?= $isOnline ? 'text-[#4CD07A]' : 'text-[#CE583A]' ?>">
                            <?= e(ucfirst($staff['status'])) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="bg-[#19212D] px-3 py-4 text-center text-xs text-[#7F8C9F]">
                Nenhum membro encontrado.
            </p>

        <?php endif; ?>

    </section>

    <div
        x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)"
        x-init="start()"
        class="space-y-4">

        <section class="border border-[#243041] bg-[#121821] p-3">

            <div class="mb-5 flex items-center justify-between gap-3">

                <h2 class="text-base font-bold uppercase text-[#8A97AA]">
                    Eventos diários
                </h2>

                <span class="text-xs font-semibold text-[#38D3F2]">
                    Hoje
                </span>

            </div>

            <div class="space-y-1">

                <template x-for="event in dailyList" :key="event.name">

                    <div class="flex min-h-10 items-center justify-between gap-3 bg-[#19212D] px-2 py-2">

                        <span
                            x-text="event.name"
                            class="min-w-0 truncate text-xs text-[#C9D3E0]">
                        </span>

                        <span
                            x-text="event.countdown"
                            class="shrink-0 text-xs font-bold tabular-nums"
                            :class="event.diff <= 60 ? 'text-[#F5C542]' : 'text-[#E8EEF6]'">
                        </span>

                    </div>

                </template>

                <p x-show="dailyList.length === 0"
                    class="bg-[#19212D] px-3 py-4 text-center text-xs text-[#7F8C9F]">
                    Nenhum evento diário configurado.
                </p>

            </div>

        </section>

        <section class="border border-[#243041] bg-[#121821] p-3">

            <h2 class="mb-5 text-base font-bold uppercase text-[#8A97AA]">
                Eventos semanais
            </h2>

            <div class="space-y-1">

                <template x-for="event in weeklyList" :key="event.name">

                    <div class="flex min-h-12 items-center justify-between gap-3 bg-[#19212D] px-2 py-2">

                        <div class="min-w-0 flex-1">

                            <p
                                x-text="event.name"
                                class="truncate text-xs font-semibold text-[#C9D3E0]">
                            </p>

                            <p
                                x-text="event.dayName"
                                class="mt-1 text-xs text-[#7F8C9F]">
                            </p>

                        </div>

                        <span
                            x-text="event.countdown"
                            class="shrink-0 text-xs font-bold tabular-nums"
                            :class="event.diff <= 60 ? 'text-[#F5C542]' : 'text-[#E8EEF6]'">
                        </span>

                    </div>

                </template>

                <p x-show="weeklyList.length === 0"
                    class="bg-[#19212D] px-3 py-4 text-center text-xs text-[#7F8C9F]">
                    Nenhum evento semanal configurado.
                </p>

            </div>

        </section>

    </div>

</div>