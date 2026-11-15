<?php
$weosAccountLinks = logged() ? array_values(array_filter([
    ['route' => 'user.panel', 'label' => 'Minha Conta', 'icon' => 'user'],
    config('user.exchange.active') ? ['route' => 'plugins.coin.index', 'label' => 'Trocar Moedas', 'icon' => 'repeat'] : null,
    config('app.plugins.market_character.active') ? ['route' => 'plugins.market.character.index', 'label' => 'Vender Char', 'icon' => 'users'] : null,
    config('app.plugins.market_items.active') ? ['route' => 'plugins.market.item.index', 'label' => 'Vender Itens', 'icon' => 'swords'] : null,
    config('app.plugins.recycle.active') ? ['route' => 'plugins.recycle.index', 'label' => 'Reciclar Itens', 'icon' => 'recycle'] : null,
    config('app.plugins.auction.active') ? ['route' => 'plugins.auction', 'label' => 'Leilões', 'icon' => 'gavel'] : null,
    ['route' => 'plugins.prizes', 'label' => 'Meus Prêmios', 'icon' => 'gift'],
    ['route' => 'user.logout', 'label' => 'Sair', 'icon' => 'log-out', 'danger' => true],
])) : [];

$weosFieldLabel = 'mb-1.5 block text-[11px] font-semibold uppercase tracking-wider text-zinc-400';
$weosFieldWrap  = 'flex h-12 items-stretch overflow-hidden rounded border border-zinc-700/70 bg-surface/80 shadow-[inset_0_1px_3px_rgba(0,0,0,.6)] transition focus-within:border-brand-500 focus-within:shadow-[0_0_0_3px_rgba(47,152,255,.22)]';
$weosFieldIcon  = 'flex w-12 shrink-0 items-center justify-center border-r border-zinc-700/70 bg-zinc-800/70 text-bronze-300';
$weosFieldInput = 'min-w-0 flex-1 bg-transparent px-4 text-sm font-medium text-white outline-none placeholder:font-normal placeholder:text-zinc-500 [&:-webkit-autofill]:[-webkit-text-fill-color:#fff] [&:-webkit-autofill]:[transition:background-color_9999s]';
?>
<div class="relative flex flex-col overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950 bg-card p-6">
    <span class="absolute inset-x-0 top-0 h-0.5 bg-bronze-400"></span>
    <span class="pointer-events-none absolute inset-x-0 top-0 h-28 bg-gradient-to-b from-bronze-400/15 to-transparent"></span>
    <h3 class="relative text-center font-serif text-base font-bold uppercase tracking-wide text-bronze-100">Painel da Conta</h3>
    <span class="relative mx-auto mb-5 mt-2 block h-px w-20 bg-gradient-to-r from-transparent via-bronze-400 to-transparent"></span>

    <?php if (logged()): ?>
        <?= view('_components.web.stat-row', ['label' => 'Nome', 'value' => account()->memb_name]) ?>
        <?= view('_components.web.stat-row', ['label' => 'Plano', 'value' => config('app.vip.types')[account()->account_plan()] ?? '-', 'value_class' => 'text-brand-400']) ?>
        <?= view('_components.web.stat-row', ['label' => 'Expira em', 'value' => account()->AccountExpireDate->to_date_br()]) ?>
        <?php foreach (account()->get_coins() as $coin): ?>
            <?= view('_components.web.stat-row', ['label' => $coin['name'], 'value' => $coin['value'], 'value_class' => 'text-bronze-200']) ?>
        <?php endforeach; ?>

        <nav class="mt-2.5 flex flex-col gap-0.5">
            <?php foreach ($weosAccountLinks as $link): ?>
                <a href="<?= e(to($link['route'])) ?>" class="group flex items-center gap-3 bg-zinc-800 px-3.5 py-2.5 text-xs font-medium uppercase tracking-wide text-zinc-300 transition-colors hover:bg-zinc-700 <?= !empty($link['danger']) ? 'hover:text-red-400' : 'hover:text-brand-400' ?>">
                    <i data-lucide="<?= e($link['icon']) ?>" class="h-4 w-4 shrink-0"></i>
                    <span class="flex-1"><?= e($link['label']) ?></span>
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5 shrink-0 opacity-40 transition group-hover:translate-x-0.5 group-hover:opacity-100"></i>
                </a>
            <?php endforeach; ?>
        </nav>
    <?php else: ?>
        <form action="<?= e(to('user.auth')) ?>" method="POST" class="relative flex flex-1 flex-col">
            <?= csrf() ?>

            <div class="mb-4">
                <label for="username" class="<?= e($weosFieldLabel) ?>">Usuário</label>
                <div class="<?= e($weosFieldWrap) ?>">
                    <span class="<?= e($weosFieldIcon) ?>"><i data-lucide="user" class="h-4 w-4"></i></span>
                    <input type="text" name="username" id="username" value="<?= e(old('username')) ?>" placeholder="Digite seu usuário" autocomplete="username" class="<?= e($weosFieldInput) ?>" />
                </div>
                <?php if ($err = error('username')): ?><span class="mt-1 block text-xs text-red-400"><?= e($err) ?></span><?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="password" class="<?= e($weosFieldLabel) ?>">Senha</label>
                <div class="<?= e($weosFieldWrap) ?>">
                    <span class="<?= e($weosFieldIcon) ?>"><i data-lucide="lock" class="h-4 w-4"></i></span>
                    <input type="password" name="upassword" id="password" placeholder="Digite sua senha" autocomplete="current-password" class="<?= e($weosFieldInput) ?>" />
                </div>
                <?php if ($err = error('upassword')): ?><span class="mt-1 block text-xs text-red-400"><?= e($err) ?></span><?php endif; ?>
            </div>

            <div class="mt-auto flex flex-col gap-3 pt-2 [&>button]:w-full">
                <?= view('_components.web.button-submit', ['title' => 'Entrar']) ?>
                <div class="flex items-center justify-between gap-3 text-xs">
                    <a href="<?= e(to('recover.password')) ?>" class="text-bronze-300 transition-colors hover:text-white">Esqueceu a senha?</a>
                    <a href="<?= e(to('register')) ?>" class="text-bronze-300 transition-colors hover:text-white">Criar conta</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>