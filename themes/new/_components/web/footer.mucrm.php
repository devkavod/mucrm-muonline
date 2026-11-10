<?php
$weosSocialIcons = ['facebook', 'x', 'youtube', 'instagram', 'discord', 'whatsapp', 'telegram', 'tik-tok', 'twitch'];
$weosSocial      = [];

foreach ((array) (config('gate.gates') ?? []) as $gate) {
    if (in_array($gate['icon'] ?? '', $weosSocialIcons, true) && !empty($gate['link'])) {
        $weosSocial[] = $gate;
    }
}

$weosSocial = array_slice($weosSocial, 0, 4);

$weosFooterNav = [
    ['route' => 'home', 'label' => 'Home'],
    ['route' => 'register', 'label' => 'Cadastro'],
    ['route' => 'rankings', 'label' => 'Rankings'],
    ['route' => 'posts.all', 'label' => 'Notícias'],
    ['route' => 'download', 'label' => 'Downloads'],
    ['route' => 'info', 'label' => 'Informações'],
    ['route' => 'donation', 'label' => 'Doações'],
];
?>
<footer class="relative border-t border-zinc-900 bg-surface bg-footer-glow pb-7">
    <div class="relative mx-auto max-w-7xl px-4">
        <div class="relative flex h-24 items-center justify-center">
            <span class="absolute inset-x-0 top-1/2 h-px bg-gradient-to-r from-transparent via-zinc-800 to-transparent"></span>
            <button type="button" class="relative flex h-11 w-11 items-center justify-center rounded-full border border-zinc-800 bg-zinc-950 text-zinc-100 transition-colors hover:text-brand-400" onclick="window.scrollTo({ top: 0, behavior: 'smooth' })" aria-label="Voltar ao topo">
                <i data-lucide="chevron-up" class="h-5 w-5"></i>
            </button>
        </div>

        <ul class="mt-1.5 flex flex-wrap items-center justify-center gap-x-6 gap-y-3 lg:gap-x-12">
            <?php foreach ($weosFooterNav as $item): ?>
                <li>
                    <a href="<?= e(to($item['route'])) ?>" class="text-xs font-medium uppercase tracking-wide transition-colors hover:text-brand-400 <?= to($item['route'])->is_route() ? 'text-brand-400' : 'text-zinc-400' ?>"><?= e($item['label']) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>

        <div class="mt-10 grid grid-cols-1 items-center gap-5 text-center lg:grid-cols-[1fr_auto_1fr] lg:text-left">
            <div class="text-xs text-zinc-500">
                Copyright <?= e(date('Y')) ?> &copy; <a href="<?= e(to('home')) ?>" class="text-bronze-300 transition-colors hover:text-white"><?= e(config('app.server.name', 'MUCRM Game Framework')) ?></a>
            </div>

            <div class="flex justify-center">
                <a href="<?= e(to('home')) ?>">
                    <img src="<?= e(src('images/logo.png')) ?>" alt="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" class="max-h-20 w-auto max-w-[260px]" />
                </a>
            </div>

            <div class="flex flex-col items-center gap-3.5 lg:items-end">
                <?php if (!empty($weosSocial)): ?>
                    <div class="flex gap-3">
                        <?php foreach ($weosSocial as $social): ?>
                            <a href="<?= e($social['link']) ?>" target="_blank" rel="noopener" title="<?= e($social['title'] ?? $social['icon']) ?>" class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-800 bg-zinc-950 transition-colors hover:border-brand-500">
                                <img src="<?= e(src('images/redes/' . $social['icon'] . '.svg')) ?>" alt="<?= e($social['icon']) ?>" class="h-3.5 w-3.5 brightness-95 invert" />
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="flex items-center gap-2.5 text-right text-xs leading-tight text-zinc-500">
                    <i data-lucide="swords" class="h-7 w-7 text-bronze-400"></i>
                    <span>Powered by <b class="font-medium text-bronze-300">MUCRM</b><br />Game Framework</span>
                </div>
            </div>
        </div>
    </div>
</footer>
