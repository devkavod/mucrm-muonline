<?php
/*
 * SiteHeader + AccountMenu + menu mobile (Alpine).
 * Itens do menu: iguais aos do tema default (muvoke_menu), os 6 primeiros ficam na barra e o resto em "Mais".
 */
require_once base_path('themes/muvoke/_helpers.php');

$menu    = $menu ?? muvoke_menu();
$account = array_key_exists('account', get_defined_vars()) ? $account : muvoke_account();
$logo    = $logo ?? src('images/logo.png');
$name    = $name ?? (string) config('app.server.name', 'MUCRM');

/* Itens que cabem na barra; o resto vai para "Mais". */
$primary = array_slice($menu, 0, 6);
$extra   = array_slice($menu, 6);
$extraOn = (bool) array_filter($extra, static fn($item) => $item['on']);

$navLink = 'relative py-2 font-display text-[13px] font-bold uppercase tracking-[0.04em] transition-colors';
$cta     = $account ? ['href' => to('download'), 'label' => 'Baixar o jogo'] : ['href' => to('register'), 'label' => 'Começar a jogar'];
?>
<header class="sticky top-0 z-40 border-b border-zinc-800 bg-[#0e0c0a]/95 backdrop-blur-md" x-data="{ mobile: false }" @keydown.escape.window="mobile = false">
    <div class="mx-auto flex h-[68px] max-w-[1400px] items-center gap-6 px-4 sm:px-6">
        <a href="<?= e(to('home')) ?>" class="shrink-0">
            <?php if ($logo): ?>
                <img src="<?= e($logo) ?>" alt="<?= e($name) ?>" title="<?= e($name) ?>" class="h-12 w-auto drop-shadow-[0_4px_12px_rgba(255,110,20,0.25)]" />
            <?php else: ?>
                <span class="display text-xl"><?= e($name) ?></span>
            <?php endif; ?>
        </a>

        <nav class="ml-4 hidden flex-1 items-center gap-7 xl:flex">
            <?php foreach ($primary as $item): ?>
                <a href="<?= e($item['href']) ?>" class="<?= $navLink ?> <?= $item['on'] ? 'text-blue-400' : 'text-zinc-200 hover:text-blue-300' ?>">
                    <?= e($item['label']) ?>
                    <?php if ($item['on']): ?>
                        <span class="absolute inset-x-0 -bottom-[13px] h-0.5 rounded-full bg-gradient-to-r from-blue-300 via-blue-500 to-blood-500"></span>
                    <?php endif; ?>
                </a>
            <?php endforeach; ?>

            <?php if ($extra): ?>
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button" class="<?= $navLink ?> flex items-center gap-1.5 <?= $extraOn ? 'text-blue-400' : 'text-zinc-200 hover:text-blue-300' ?>" @click="open = !open" :aria-expanded="open">
                        Mais
                        <span class="inline-flex transition-transform" :class="open && 'rotate-180'"><i data-lucide="chevron-down" class="h-3.5 w-3.5"></i></span>
                    </button>
                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute left-0 top-full z-50 mt-5 w-64 rounded-2xl border border-zinc-800 bg-panel p-2 shadow-[0_30px_60px_-20px_rgba(0,0,0,0.95)]">
                        <?php foreach ($extra as $item): ?>
                            <a href="<?= e($item['href']) ?>" class="block rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors <?= $item['on'] ? 'bg-blue-950/60 text-blue-300' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' ?>">
                                <?= e($item['label']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </nav>

        <div class="ml-auto flex items-center gap-2.5 xl:ml-0">
            <?php if (!$account): ?>
                <button type="button" class="btn-ghost btn-sm" @click="$store.login.show()">
                    <i data-lucide="log-in" class="h-4 w-4"></i>
                    Entrar
                </button>
            <?php else: ?>
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                    <button type="button" class="btn-ghost btn-sm" :aria-expanded="open" @click="open = !open">
                        <i data-lucide="user-round" class="h-4 w-4"></i>
                        <span class="max-w-[120px] truncate"><?= e($account['name'] ?: 'Minha conta') ?></span>
                        <span class="inline-flex transition-transform" :class="open && 'rotate-180'"><i data-lucide="chevron-down" class="h-3.5 w-3.5"></i></span>
                    </button>

                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="absolute right-0 top-full z-50 mt-3 w-[300px] rounded-2xl border border-zinc-800 bg-zinc-950 shadow-[0_30px_60px_-20px_rgba(0,0,0,0.95)]">
                        <div class="border-b border-zinc-800 p-4">
                            <p class="eyebrow">Minha conta</p>
                            <p class="mt-1.5 truncate font-display text-lg font-extrabold text-white"><?= e($account['name']) ?></p>
                            <dl class="mt-3 grid grid-cols-2 gap-2 text-xs">
                                <?php if ($account['plan']): ?>
                                    <div class="rounded-xl bg-zinc-900 px-3 py-2">
                                        <dt class="text-zinc-500">Plano</dt>
                                        <dd class="mt-0.5 font-bold uppercase text-blue-400"><?= e($account['plan']) ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php if ($account['expires']): ?>
                                    <div class="rounded-xl bg-zinc-900 px-3 py-2">
                                        <dt class="text-zinc-500">Expira em</dt>
                                        <dd class="mt-0.5 text-zinc-100"><?= e($account['expires']) ?></dd>
                                    </div>
                                <?php endif; ?>
                                <?php foreach ($account['coins'] as $coin): ?>
                                    <div class="rounded-xl bg-zinc-900 px-3 py-2">
                                        <dt class="truncate text-zinc-500"><?= e($coin['name']) ?></dt>
                                        <dd class="mt-0.5 font-bold text-white"><?= e($coin['value']) ?></dd>
                                    </div>
                                <?php endforeach; ?>
                            </dl>
                        </div>
                        <nav class="p-2">
                            <?php foreach ($account['links'] as $item): ?>
                                <a href="<?= e($item['href']) ?>" class="flex items-center justify-between rounded-xl px-3 py-2 text-sm font-semibold transition-colors <?= $item['leave'] ? 'text-zinc-500 hover:bg-blood-950/60 hover:text-blood-300' : 'text-zinc-200 hover:bg-zinc-900 hover:text-white' ?>">
                                    <?= e($item['label']) ?>
                                    <?php if ($item['leave']): ?>
                                        <i data-lucide="log-out" class="h-[15px] w-[15px]"></i>
                                    <?php else: ?>
                                        <i data-lucide="chevron-right" class="h-[15px] w-[15px] text-zinc-600"></i>
                                    <?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </nav>
                    </div>
                </div>
            <?php endif; ?>

            <a href="<?= e($cta['href']) ?>" class="btn-primary btn-sm hidden sm:inline-flex"><?= e($cta['label']) ?></a>

            <button type="button" class="flex h-10 w-10 items-center justify-center rounded-full border border-zinc-700 text-zinc-200 transition-colors hover:border-blue-400/60 xl:hidden"
                :aria-expanded="mobile" aria-label="Menu" @click="mobile = !mobile">
                <span x-show="mobile" x-cloak><i data-lucide="x" class="h-[18px] w-[18px]"></i></span>
                <span x-show="!mobile"><i data-lucide="menu" class="h-[18px] w-[18px]"></i></span>
            </button>
        </div>
    </div>

    <nav x-show="mobile" x-cloak class="max-h-[70vh] overflow-y-auto border-t border-zinc-800 bg-panel px-4 py-3 xl:hidden">
        <?php foreach ($menu as $item): ?>
            <a href="<?= e($item['href']) ?>" class="block rounded-xl px-3 py-2.5 font-display text-sm font-bold uppercase <?= $item['on'] ? 'bg-blue-950/60 text-blue-300' : 'text-zinc-300' ?>">
                <?= e($item['label']) ?>
            </a>
        <?php endforeach; ?>
        <a href="<?= e($cta['href']) ?>" class="btn-primary btn-sm mt-3 w-full sm:hidden"><?= e($cta['label']) ?></a>
    </nav>
</header>
