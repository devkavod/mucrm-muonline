<?php
/* HomeHero.vue — params: server (muvoke_server()), online (muvoke_online()), name, banner (URL), logged. */
require_once base_path('themes/muvoke/_helpers.php');

$server = $server ?? muvoke_server();
$online = $online ?? muvoke_online();
$name   = $name ?? $server['name'];
$banner = $banner ?? theme_src('images/banner.jpg');
$logged = $logged ?? logged();

$total    = array_sum(array_map(static fn($row) => (int) $row['total'], $online));
$headline = $server['experience'] ?: $name;
$reset    = trim((string) $server['type_reset']);
$subtitle = $reset !== '' ? 'Reset ' . $reset : '';

$chips = array_values(array_filter([
    $server['max_level'] ? 'Level máx. ' . $server['max_level'] : null,
    $server['max_points'] && $server['max_points'] !== '0' ? $server['max_points'] . ' pontos' : null,
    $server['drop'] ? 'Drop ' . $server['drop'] : null,
]));
?>
<section id="inicio" class="relative scroll-mt-32 overflow-hidden border-b border-zinc-800/60">
    <?php if ($banner): ?>
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('<?= e($banner) ?>')"></div>
    <?php endif; ?>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,rgba(11,9,7,0.45)_0%,rgba(11,9,7,0.85)_70%)]"></div>
    <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-page to-transparent"></div>

    <div class="relative mx-auto flex min-h-[500px] max-w-[1400px] flex-col items-center justify-center px-4 py-14 text-center sm:px-6">
        <p class="display text-4xl drop-shadow-[0_4px_16px_rgba(0,0,0,0.8)] sm:text-5xl">
            <?= e($name) ?><?php if ($server['version']): ?><sup class="ml-1 align-super text-base font-extrabold normal-case sm:text-lg"><?= e($server['version']) ?></sup><?php endif; ?>
        </p>
        <h1 class="display text-gold mt-1 text-6xl drop-shadow-[0_6px_30px_rgba(255,120,28,0.35)] sm:text-8xl"><?= e($headline) ?></h1>
        <?php if ($subtitle !== ''): ?>
            <p class="mt-4 text-lg text-zinc-100 drop-shadow-[0_2px_8px_rgba(0,0,0,0.9)]"><?= e($subtitle) ?></p>
        <?php endif; ?>

        <?php if ($chips): ?>
            <div class="mt-6 flex flex-wrap items-center justify-center rounded-xl border border-white/10 bg-black/50 py-2 backdrop-blur-sm">
                <?php foreach ($chips as $index => $chip): ?>
                    <span class="px-5 py-1 text-[15px] text-zinc-100 <?= $index ? 'border-l border-white/15' : '' ?>"><?= e($chip) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <a href="<?= e(to('players.online')) ?>" class="mt-3 flex items-center rounded-xl border border-white/10 bg-black/50 py-2 backdrop-blur-sm transition-colors hover:border-blue-400/40">
            <span class="flex items-center gap-2.5 px-5 font-display text-sm font-extrabold uppercase tracking-[0.06em] text-white">
                Servidor online
            </span>
            <span class="flex items-baseline gap-2 border-l border-white/15 px-5">
                <span class="font-display text-xl font-extrabold text-blue-400"><?= e(muvoke_money($total)) ?></span>
                <span class="font-display text-xs font-extrabold uppercase text-zinc-300">total online</span>
            </span>
        </a>

        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <?php if (!$logged): ?>
                <a href="<?= e(to('register')) ?>" class="btn-primary btn-lg">Jogar grátis</a>
            <?php else: ?>
                <a href="<?= e(to('user.panel')) ?>" class="btn-primary btn-lg">Minha conta</a>
            <?php endif; ?>
            <a href="<?= e(to('download')) ?>" class="btn-ghost btn-lg">Baixar o jogo</a>
            <a href="<?= e(to('info')) ?>#eventos" class="btn-ghost btn-lg">Eventos automáticos</a>
        </div>
    </div>
</section>
