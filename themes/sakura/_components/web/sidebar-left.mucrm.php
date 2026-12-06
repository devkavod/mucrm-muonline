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

<div class="sk-side w-full min-w-0 text-[#313636]">

    <section class="relative border border-[#DAE1E2] bg-[#FFFFFF] p-3">

        <div class="absolute -top-px left-1/2 h-[3px] w-[100px] -translate-x-1/2 bg-[#34989D]"></div>

        <h2 class="mb-5 text-base font-bold uppercase text-[#6E7576]">
            <?= logged() ? 'Minha Conta' : 'Login' ?>
        </h2>

        <?php if (logged()): ?>

            <div class="space-y-4">

                <div class="border border-[#DEE5E6] bg-[#EFF3F3] p-3">

                    <p class="text-xs text-[#7D8485]">
                        Bem-vindo de volta,
                    </p>

                    <p class="mt-1 truncate text-sm font-bold text-[#202525]">
                        <?= e(account()->memb_name) ?>
                    </p>

                </div>

                <div class="space-y-1">

                    <div class="flex items-center justify-between gap-3 bg-[#EFF3F3] px-2 py-2">

                        <span class="text-xs text-[#313636]">
                            Plano atual
                        </span>

                        <span class="text-xs font-semibold text-[#202525]">
                            <?= e(config('app.vip.types')[account()->account_plan()] ?? 'Padrão') ?>
                        </span>

                    </div>

                    <div class="flex items-center justify-between gap-3 bg-[#EFF3F3] px-2 py-2">

                        <span class="text-xs text-[#313636]">
                            Expira em
                        </span>

                        <span class="text-xs font-semibold text-[#202525]">
                            <?= e(account()->AccountExpireDate->to_date_br()) ?>
                        </span>

                    </div>

                    <?php foreach (account()->get_coins() as $coin): ?>

                        <div class="flex items-center justify-between gap-3 bg-[#EFF3F3] px-2 py-2">

                            <span class="min-w-0 truncate text-xs text-[#313636]">
                                <?= e($coin['name']) ?>
                            </span>

                            <span class="shrink-0 text-xs font-semibold text-[#202525]">
                                <?= e($coin['value']) ?>
                            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="space-y-1">

                    <h3 class="pb-2 text-xs font-bold uppercase text-[#6E7576]">
                        Gerenciar conta
                    </h3>

                    <?php foreach ($accountMenu as $item): ?>

                        <?php $active = to($item['route'])->is_route(); ?>

                        <a href="<?= e(to($item['route'])) ?>"
                            <?= $active ? 'aria-current="page"' : '' ?>
                            class="flex min-h-10 items-center justify-between bg-[#EFF3F3] px-3 py-2 text-xs font-semibold transition-colors <?= $active ? 'text-[#34989D]' : 'text-[#313636] hover:bg-[#E6ECED] hover:text-[#202525]' ?>">

                            <span><?= e($item['label']) ?></span>

                        </a>

                    <?php endforeach; ?>

                </div>

                <a href="<?= e(to('user.logout')) ?>"
                    class="flex min-h-11 w-full items-center justify-center bg-[#328B90] px-4 py-3 text-sm font-bold uppercase text-white transition-colors hover:bg-[#319094]">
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
                        class="h-11 w-full min-w-0 rounded-none border border-[#C8D0D1] bg-[#F0F4F5] px-3 text-sm text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] focus:border-[#34989D]" />

                    <?= view('_components.web.input-error', ['name' => 'username']) ?>

                </div>

                <div class="text-right">

                    <a href="<?= e(to('recover.password')) ?>"
                        class="text-xs font-bold uppercase text-[#3D4445] transition-colors hover:text-[#34989D]">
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
                        class="h-11 w-full min-w-0 rounded-none border border-[#C8D0D1] bg-[#F0F4F5] px-3 text-sm text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] focus:border-[#34989D]" />

                    <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                </div>

                <div class="[&_button]:!w-full">

                    <?= view('_components.web.button-submit', ['title' => 'Login']) ?>

                </div>

                <div class="border-t border-[#E0E7E8] pt-3 text-center">

                    <span class="text-xs text-[#7D8485]">
                        Ainda não possui uma conta?
                    </span>

                    <a href="<?= e(to('register')) ?>"
                        class="mt-2 block bg-[#E6ECED] px-3 py-3 text-xs font-bold uppercase text-[#3D4445] transition-colors hover:bg-[#DBE4E4] hover:text-[#202525]">
                        Criar conta
                    </a>

                </div>

            </form>

        <?php endif; ?>

    </section>

    <section class="border border-[#DAE1E2] bg-[#FFFFFF] p-3">

        <h2 class="mb-5 text-base font-bold uppercase text-[#6E7576]">
            Servidor
        </h2>

        <div class="space-y-1">

            <?php foreach ($serverInfo as $info): ?>

                <div class="flex min-h-7 items-center justify-between gap-3 bg-[#EFF3F3] px-2 py-1.5">

                    <span class="min-w-0 text-xs text-[#313636]">
                        <?= e($info['label']) ?>
                    </span>

                    <span class="min-w-0 break-words text-right text-xs font-semibold text-[#202525]">
                        <?= e($info['value']) ?>
                    </span>

                </div>

            <?php endforeach; ?>

        </div>


    </section>

    <section class="border border-[#DAE1E2] bg-[#FFFFFF] p-3">

        <h2 class="mb-5 text-base font-bold uppercase text-[#6E7576]">
            Equipe
        </h2>

        <?php $staffs = get_staffs(); ?>

        <?php if (!empty($staffs)): ?>

            <div class="space-y-1">

                <?php foreach ($staffs as $staff): ?>

                    <?php $isOnline = strtolower((string) $staff['status']) === 'online'; ?>

                    <div class="flex min-h-8 items-center justify-between gap-3 bg-[#EFF3F3] px-2 py-2">

                        <span class="min-w-0 truncate text-xs text-[#313636]" title="<?= e($staff['name']) ?>">
                            <?= e($staff['name']) ?>
                        </span>

                        <span class="shrink-0 text-xs font-medium <?= $isOnline ? 'text-[#2E8B57]' : 'text-[#D14B66]' ?>">
                            <?= e(ucfirst($staff['status'])) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <p class="bg-[#EFF3F3] px-3 py-4 text-center text-xs text-[#7D8485]">
                Nenhum membro encontrado.
            </p>

        <?php endif; ?>

    </section>

</div>
