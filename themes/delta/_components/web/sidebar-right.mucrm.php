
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

<aside class="w-full min-w-0 space-y-4 font-sans text-[#EDEBE7]">

    <section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619]">

        <div class="flex items-center justify-between border-b border-white/10 bg-[#1B1C20] px-4 py-3.5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#EEEAE4]">
                <?= logged() ? 'Minha Conta' : 'Entrar' ?>
            </h2>
        </div>

        <?php if (logged()): ?>

            <div class="p-4">

                <div class="flex min-w-0 items-center gap-3 border-b border-white/10 pb-4">

                    <div class="flex size-11 shrink-0 items-center justify-center rounded-lg border border-[#725638] bg-[#26211C]">
                        <span class="text-lg font-bold uppercase text-[#D7B083]">
                            <?= e(substr((string) account()->memb_name, 0, 1)) ?>
                        </span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-[#969499]">
                            Bem-vindo de volta
                        </p>

                        <p class="mt-1 truncate text-sm font-bold text-white" title="<?= e(account()->memb_name) ?>">
                            <?= e(account()->memb_name) ?>
                        </p>
                    </div>

                </div>

                <div class="divide-y divide-white/10 py-2">

                    <div class="flex items-center justify-between gap-3 py-3">
                        <span class="text-xs text-[#9D9BA0]">
                            Plano atual
                        </span>

                        <span class="text-xs font-bold uppercase text-[#D9B487]">
                            <?= e(config('app.vip.types')[account()->account_plan()]) ?>
                        </span>
                    </div>

                    <div class="flex items-center justify-between gap-3 py-3">
                        <span class="text-xs text-[#9D9BA0]">
                            Expira em
                        </span>

                        <span class="text-right text-xs font-semibold text-[#E4E0DA]">
                            <?= e(account()->AccountExpireDate->to_date_br()) ?>
                        </span>
                    </div>

                    <?php foreach (account()->get_coins() as $coin): ?>

                        <div class="flex items-center justify-between gap-3 py-3">
                            <span class="min-w-0 truncate text-xs text-[#9D9BA0]" title="<?= e($coin['name']) ?>">
                                <?= e($coin['name']) ?>
                            </span>

                            <span class="shrink-0 text-xs font-bold tabular-nums text-[#E4E0DA]">
                                <?= e($coin['value']) ?>
                            </span>
                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="border-t border-white/10 pt-4">

                    <p class="mb-3 text-xs font-bold uppercase tracking-wider text-[#B7A48F]">
                        Gerenciar conta
                    </p>

                    <nav class="space-y-1" aria-label="Opções da conta">

                        <?php foreach ($accountMenu as $item): ?>

                            <?php $active = to($item['route'])->is_route(); ?>

                            <a href="<?= e(to($item['route'])) ?>"
                                <?= $active ? 'aria-current="page"' : '' ?>
                                class="flex min-h-10 items-center justify-between gap-3 rounded-md px-3 py-2.5 text-xs font-semibold transition-colors
                                <?= $active
                                    ? 'bg-[#30281F] text-[#E5BD8C]'
                                    : 'text-[#B7B4B5] hover:bg-white/[0.05] hover:text-white' ?>">

                                <span><?= e($item['label']) ?></span>

                                <span class="text-xs text-[#8C8277]">›</span>

                            </a>

                        <?php endforeach; ?>

                        <div class="!mt-3 border-t border-white/10 pt-3">

                            <a href="<?= e(to('user.logout')) ?>"
                                class="flex min-h-10 items-center justify-between rounded-md px-3 py-2.5 text-xs font-semibold text-[#B9A5A5] transition-colors hover:bg-red-950/20 hover:text-red-300">

                                <span>Sair da conta</span>
                                <span>›</span>

                            </a>

                        </div>

                    </nav>

                </div>

            </div>

        <?php else: ?>

            <div class="p-4">

                <p class="mb-5 text-xs leading-5 text-[#A5A2A5]">
                    Entre na sua conta para acessar seus personagens e acompanhar sua jornada.
                </p>

                <form action="<?= e(to('user.auth')) ?>" method="POST" class="space-y-4">

                    <?= csrf() ?>

                    <?= view('_components.web.alert-message') ?>

                    <div class="space-y-2">

                        <label for="username" class="block text-xs font-semibold text-[#DEDAD5]">
                            Usuário
                        </label>

                        <input
                            type="text"
                            name="username"
                            id="username"
                            placeholder="Digite seu usuário"
                            autocomplete="username"
                            required
                            class="h-11 w-full rounded-md border border-white/10 bg-[#202125] px-3.5 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] focus:border-[#BF9869] focus:bg-[#25262B]" />

                        <?= view('_components.web.input-error', ['name' => 'username']) ?>

                    </div>

                    <div class="space-y-2">

                        <label for="password" class="block text-xs font-semibold text-[#DEDAD5]">
                            Senha
                        </label>

                        <input
                            type="password"
                            name="upassword"
                            id="password"
                            placeholder="Digite sua senha"
                            autocomplete="current-password"
                            required
                            class="h-11 w-full rounded-md border border-white/10 bg-[#202125] px-3.5 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] focus:border-[#BF9869] focus:bg-[#25262B]" />

                        <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                    </div>

                    <div class="pt-1 [&_button]:!min-h-11 [&_button]:!w-full [&_button]:!rounded-md [&_button]:!border-[#C9A170] [&_button]:!bg-[#BD9564] [&_button]:!text-sm [&_button]:!font-bold [&_button]:!text-[#141414] [&_button]:hover:!bg-[#D2AD7C]">

                        <?= view('_components.web.button-submit', ['title' => 'Entrar']) ?>

                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-white/10 pt-4">

                        <a href="<?= e(to('register')) ?>"
                            class="text-xs font-bold text-[#D5AD7E] transition-colors hover:text-[#F1D2AB]">
                            Criar conta
                        </a>

                        <a href="<?= e(to('recover.password')) ?>"
                            class="text-xs text-[#A5A0A0] transition-colors hover:text-white">
                            Esqueceu a senha?
                        </a>

                    </div>

                </form>

            </div>

        <?php endif; ?>

    </section>

    <section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619]">

        <div class="border-b border-white/10 bg-[#1B1C20] px-4 py-3.5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#EEEAE4]">
                Informações
            </h2>
        </div>

        <div class="px-4 py-2">

            <div class="divide-y divide-white/10">

                <?php foreach ($serverInfo as $info): ?>

                    <div class="flex items-start justify-between gap-4 py-3">

                        <span class="shrink-0 text-xs text-[#A09DA1]">
                            <?= e($info['label']) ?>
                        </span>

                        <span class="min-w-0 break-words text-right text-xs font-semibold text-[#E6E2DD]">
                            <?= e($info['value']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

        <div class="border-t border-white/10 bg-[#191A1E] px-4 py-3">

            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#C9B79F]">
                    Jogadores online
                </h3>
            </div>

            <div class="space-y-2">

                <?php foreach (get_accounts_online() as $server => $total): ?>

                    <div class="flex items-center justify-between gap-3 rounded-md border border-white/10 bg-[#222327] px-3 py-3">

                        <span class="min-w-0 truncate text-xs font-medium text-[#C8C5C5]" title="<?= e($server) ?>">
                            <?= e($server) ?>
                        </span>

                        <span class="shrink-0 text-sm font-bold tabular-nums text-[#DAB17C]">
                            <?= e($total) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619]">

        <div class="border-b border-white/10 bg-[#1B1C20] px-4 py-3.5">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#EEEAE4]">
                Equipe
            </h2>
        </div>

        <div class="px-4 py-2">

            <?php $staffs = get_staffs(); ?>

            <?php if (!empty($staffs)): ?>

                <div class="divide-y divide-white/10">

                    <?php foreach ($staffs as $staff): ?>

                        <?php $isOnline = strtolower((string) $staff['status']) === 'online'; ?>

                        <div class="flex items-center justify-between gap-3 py-3">

                            <span class="min-w-0 truncate text-xs font-semibold text-[#D4D0CA]" title="<?= e($staff['name']) ?>">
                                <?= e($staff['name']) ?>
                            </span>

                            <span class="flex shrink-0 items-center gap-2 text-xs font-medium <?= $isOnline ? 'text-emerald-400' : 'text-[#908C91]' ?>">

                                <span class="size-1.5 rounded-full <?= $isOnline ? 'bg-emerald-400' : 'bg-[#77747A]' ?>"></span>

                                <?= e(ucfirst($staff['status'])) ?>

                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <p class="py-5 text-center text-xs text-[#969297]">
                    Nenhum membro ativo.
                </p>

            <?php endif; ?>

        </div>

    </section>

    <div
        x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)"
        x-init="start()"
        class="space-y-4">

        <section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619]">

            <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-[#1B1C20] px-4 py-3.5">

                <h2 class="text-xs font-bold uppercase tracking-wider text-[#EEEAE4]">
                    Eventos diários
                </h2>

                <span class="text-xs font-medium text-[#B79B77]">
                    Hoje
                </span>

            </div>

            <div class="px-4 py-2">

                <div class="divide-y divide-white/10">

                    <template x-for="event in dailyList" :key="event.name">

                        <div class="flex min-h-12 items-center justify-between gap-3 py-3">

                            <span
                                x-text="event.name"
                                class="min-w-0 truncate text-xs font-semibold text-[#CCC8C4]">
                            </span>

                            <span
                                x-text="event.countdown"
                                class="shrink-0 text-xs font-bold tabular-nums"
                                :class="event.diff <= 60 ? 'text-[#E4B779]' : 'text-[#A9A6A8]'">
                            </span>

                        </div>

                    </template>

                </div>

                <p x-show="dailyList.length === 0"
                    class="py-5 text-center text-xs text-[#969297]">
                    Nenhum evento diário configurado.
                </p>

            </div>

        </section>

        <section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619]">

            <div class="border-b border-white/10 bg-[#1B1C20] px-4 py-3.5">

                <h2 class="text-xs font-bold uppercase tracking-wider text-[#EEEAE4]">
                    Eventos semanais
                </h2>

            </div>

            <div class="px-4 py-2">

                <div class="divide-y divide-white/10">

                    <template x-for="event in weeklyList" :key="event.name">

                        <div class="flex min-h-14 items-center justify-between gap-3 py-3">

                            <div class="min-w-0 flex-1">

                                <p
                                    x-text="event.name"
                                    class="truncate text-xs font-semibold text-[#CCC8C4]">
                                </p>

                                <p
                                    x-text="event.dayName"
                                    class="mt-1 text-xs text-[#89868B]">
                                </p>

                            </div>

                            <span
                                x-text="event.countdown"
                                class="shrink-0 text-xs font-bold tabular-nums"
                                :class="event.diff <= 60 ? 'text-[#E4B779]' : 'text-[#A9A6A8]'">
                            </span>

                        </div>

                    </template>

                </div>

                <p x-show="weeklyList.length === 0"
                    class="py-5 text-center text-xs text-[#969297]">
                    Nenhum evento semanal configurado.
                </p>

            </div>

        </section>

    </div>

</aside>
