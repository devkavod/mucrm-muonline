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

<div class="w-full min-w-0 space-y-4 text-[#C5C6BE]">

    <section class="relative border border-[#292929] bg-[#171717] p-3">

        <div class="absolute -top-px left-1/2 h-[3px] w-[100px] -translate-x-1/2 bg-[#0D74BC]"></div>

        <h2 class="mb-5 text-base font-bold uppercase text-[#9D9D9D]">
            <?= logged() ? 'Minha Conta' : 'Login' ?>
        </h2>

        <?php if (logged()): ?>

            <div class="space-y-4">

                <div class="border border-[#353535] bg-[#201F1F] p-3">

                    <p class="text-xs text-[#929292]">
                        Bem-vindo de volta,
                    </p>

                    <p class="mt-1 truncate text-sm font-bold text-white">
                        <?= e(account()->memb_name) ?>
                    </p>

                </div>

                <div class="space-y-1">

                    <div class="flex items-center justify-between gap-3 bg-[#201F1F] px-2 py-2">

                        <span class="text-xs text-[#C5C6BE]">
                            Plano atual
                        </span>

                        <span class="text-xs font-semibold text-white">
                            <?= e(config('app.vip.types')[account()->account_plan()] ?? 'Padrão') ?>
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-3 bg-[#201F1F] px-2 py-2">

                        <span class="text-xs text-[#C5C6BE]">
                            Expira em
                        </span>

                        <span class="text-xs font-semibold text-white">
                            <?= e(account()->AccountExpireDate->to_date_br()) ?>
                        </span>

                    </div>

                    <?php foreach (account()->get_coins() as $coin): ?>

                        <div class="flex items-center justify-between gap-3 bg-[#201F1F] px-2 py-2">

                            <span class="min-w-0 truncate text-xs text-[#C5C6BE]">
                                <?= e($coin['name']) ?>
                            </span>

                            <span class="shrink-0 text-xs font-semibold text-white">
                                <?= e($coin['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="space-y-1">

                    <h3 class="pb-2 text-xs font-bold uppercase text-[#9D9D9D]">
                        Gerenciar conta
                    </h3>

                    <?php foreach ($accountMenu as $item): ?>

                        <?php $active = to($item['route'])->is_route(); ?>

                        <a href="<?= e(to($item['route'])) ?>"
                            <?= $active ? 'aria-current="page"' : '' ?>
                            class="flex min-h-10 items-center justify-between bg-[#201F1F] px-3 py-2 text-xs font-semibold transition-colors <?= $active ? 'text-[#51A8E8]' : 'text-[#C5C6BE] hover:bg-[#2B2B2B] hover:text-white' ?>">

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
                        class="h-11 w-full min-w-0 rounded-none border border-[#3E3E3E] bg-[#2A2929] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#737376] focus:border-[#0D74BC]" />

                    <?= view('_components.web.input-error', ['name' => 'username']) ?>

                </div>

                <div class="text-right">

                    <a href="<?= e(to('recover.password')) ?>"
                        class="text-xs font-bold uppercase text-[#D5D5D5] transition-colors hover:text-[#0D96F1]">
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
                        class="h-11 w-full min-w-0 rounded-none border border-[#3E3E3E] bg-[#2A2929] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#737376] focus:border-[#0D74BC]" />

                    <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                </div>

                <div class="[&_button]:!min-h-11 [&_button]:!w-full [&_button]:!rounded-none [&_button]:!border-0 [&_button]:!bg-[#044573] [&_button]:!px-4 [&_button]:!py-3 [&_button]:!text-sm [&_button]:!font-bold [&_button]:!uppercase [&_button]:!text-white [&_button]:hover:!bg-[#1167A4]">

                    <?= view('_components.web.button-submit', ['title' => 'Login']) ?>

                </div>

                <div class="border-t border-[#2E2E2E] pt-3 text-center">

                    <span class="text-xs text-[#858585]">
                        Ainda não possui uma conta?
                    </span>

                    <a href="<?= e(to('register')) ?>"
                        class="mt-2 block bg-[#252525] px-3 py-3 text-xs font-bold uppercase text-[#D5D5D5] transition-colors hover:bg-[#333333] hover:text-white">
                        Criar conta
                    </a>

                </div>

            </form>

        <?php endif; ?>

    </section>

    <section class="border border-[#292929] bg-[#171717] p-3">

        <h2 class="mb-5 text-base font-bold uppercase text-[#9D9D9D]">
            Servidor
        </h2>

        <div class="space-y-1">

            <?php foreach ($serverInfo as $info): ?>

                <div class="flex min-h-7 items-center justify-between gap-3 bg-[#201F1F] px-2 py-1.5">

                    <span class="min-w-0 text-xs text-[#C5C6BE]">
                        <?= e($info['label']) ?>
                    </span>

                    <span class="min-w-0 break-words text-right text-xs font-semibold text-white">
                        <?= e($info['value']) ?>
                    </span>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="mt-4 border-t border-[#303030] pt-4">

            <h3 class="mb-3 text-sm font-bold uppercase text-[#9D9D9D]">
                Jogadores online
            </h3>

            <div class="space-y-1">

                <?php foreach (get_accounts_online() as $server => $total): ?>

                    <div class="flex min-h-8 items-center justify-between gap-3 bg-[#201F1F] px-2 py-2">

                        <span class="min-w-0 truncate text-xs text-[#C5C6BE]" title="<?= e($server) ?>">
                            <?= e($server) ?>
                        </span>

                        <span class="shrink-0 text-xs font-bold text-[#40B759]">
                            <?= e($total) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <section class="border border-[#292929] bg-[#171717] p-3">

        <h2 class="mb-5 text-base font-bold uppercase text-[#9D9D9D]">
            Equipe
        </h2>

        <?php $staffs = get_staffs(); ?>

        <?php if (!empty($staffs)): ?>

            <div class="space-y-1">

                <?php foreach ($staffs as $staff): ?>

                    <?php $isOnline = strtolower((string) $staff['status']) === 'online'; ?>

                    <div class="flex min-h-8 items-center justify-between gap-3 bg-[#201F1F] px-2 py-2">

                        <span class="min-w-0 truncate text-xs text-[#C5C6BE]" title="<?= e($staff['name']) ?>">
                            <?= e($staff['name']) ?>
                        </span>

                        <span class="shrink-0 text-xs font-medium <?= $isOnline ? 'text-[#40B759]' : 'text-[#CE583A]' ?>">
                            <?= e(ucfirst($staff['status'])) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="bg-[#201F1F] px-3 py-4 text-center text-xs text-[#858585]">
                Nenhum membro encontrado.
            </p>

        <?php endif; ?>

    </section>

    <div
        x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)"
        x-init="start()"
        class="space-y-4">

        <section class="border border-[#292929] bg-[#171717] p-3">

            <div class="mb-5 flex items-center justify-between gap-3">

                <h2 class="text-base font-bold uppercase text-[#9D9D9D]">
                    Eventos diários
                </h2>

                <span class="text-xs font-semibold text-[#0D96F1]">
                    Hoje
                </span>

            </div>

            <div class="space-y-1">

                <template x-for="event in dailyList" :key="event.name">

                    <div class="flex min-h-10 items-center justify-between gap-3 bg-[#201F1F] px-2 py-2">

                        <span
                            x-text="event.name"
                            class="min-w-0 truncate text-xs text-[#C5C6BE]">
                        </span>

                        <span
                            x-text="event.countdown"
                            class="shrink-0 text-xs font-bold tabular-nums"
                            :class="event.diff <= 60 ? 'text-[#FFD400]' : 'text-white'">
                        </span>

                    </div>

                </template>

                <p x-show="dailyList.length === 0"
                    class="bg-[#201F1F] px-3 py-4 text-center text-xs text-[#858585]">
                    Nenhum evento diário configurado.
                </p>

            </div>

        </section>

        <section class="border border-[#292929] bg-[#171717] p-3">

            <h2 class="mb-5 text-base font-bold uppercase text-[#9D9D9D]">
                Eventos semanais
            </h2>

            <div class="space-y-1">

                <template x-for="event in weeklyList" :key="event.name">

                    <div class="flex min-h-12 items-center justify-between gap-3 bg-[#201F1F] px-2 py-2">

                        <div class="min-w-0 flex-1">

                            <p
                                x-text="event.name"
                                class="truncate text-xs font-semibold text-[#C5C6BE]">
                            </p>

                            <p
                                x-text="event.dayName"
                                class="mt-1 text-xs text-[#858585]">
                            </p>

                        </div>

                        <span
                            x-text="event.countdown"
                            class="shrink-0 text-xs font-bold tabular-nums"
                            :class="event.diff <= 60 ? 'text-[#FFD400]' : 'text-white'">
                        </span>

                    </div>

                </template>

                <p x-show="weeklyList.length === 0"
                    class="bg-[#201F1F] px-3 py-4 text-center text-xs text-[#858585]">
                    Nenhum evento semanal configurado.
                </p>

            </div>

        </section>

    </div>

</div>