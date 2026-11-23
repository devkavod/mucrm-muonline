<?php
$active = $active ?? '';
$pluginOn = (bool) (config('app.plugins.finance.active') ?? config('app.plugins.finance'));
$items = [
    'dashboard'  => ['route' => 'admin.finance', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'],
    'revenues'   => ['route' => 'admin.finance.revenues', 'label' => 'Receitas', 'icon' => 'trending-up'],
    'expenses'   => ['route' => 'admin.finance.expenses', 'label' => 'Despesas', 'icon' => 'trending-down'],
    'history'    => ['route' => 'admin.finance.history', 'label' => 'Histórico', 'icon' => 'list'],
    'reports'    => ['route' => 'admin.finance.reports', 'label' => 'Relatórios', 'icon' => 'file-bar-chart'],
    'categories' => ['route' => 'admin.finance.categories', 'label' => 'Categorias', 'icon' => 'tags'],
];
?>
<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap gap-1.5">
        <?php foreach ($items as $key => $item): ?>
            <a href="<?= e(to($item['route'])) ?>"
                class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold transition-colors
                <?= $active === $key
                    ? 'bg-zinc-900 text-white'
                    : 'bg-[#0A0A0A] border border-[#222222] text-[#A1A1A1] hover:bg-[#171717]' ?>">
                <i data-lucide="<?= e($item['icon']) ?>" class="w-3.5 h-3.5"></i>
                <?= e($item['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form action="<?= e(to('admin.finance.toggle.plugin')) ?>" method="post" class="m-0">
        <?= csrf() ?>
        <?= method('PATCH') ?>
        <div class="flex items-center gap-2">
            <span class="text-[10px] font-bold uppercase tracking-tighter <?= $pluginOn ? 'text-emerald-400' : 'text-red-500' ?>">
                <?= $pluginOn ? 'Plugin ativo' : 'Plugin desativado' ?>
            </span>
            <button type="submit"
                class="relative inline-flex h-5 w-10 items-center rounded-full transition-colors focus:outline-none <?= $pluginOn ? 'bg-emerald-500' : 'bg-[#333333]' ?>">
                <span class="inline-block h-3 w-3 transform rounded-full bg-[#0A0A0A] transition-transform <?= $pluginOn ? 'translate-x-6' : 'translate-x-1' ?>"></span>
            </button>
        </div>
    </form>
</div>
