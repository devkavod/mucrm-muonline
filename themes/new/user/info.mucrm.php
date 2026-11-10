<?php
$coins      = account()->get_coins() ?: [];
$characters = account()->characters;
$classes    = config('character.classes');
$links      = array_values(array_filter([
    config('user.alter_email', true) ? ['route' => 'user.email', 'label' => 'E-mail', 'icon' => 'mail'] : null,
    config('user.alter_password', true) ? ['route' => 'user.password', 'label' => 'Senha', 'icon' => 'key-round'] : null,
    config('user.alter_personalid', true) ? ['route' => 'user.pid', 'label' => 'Personal ID', 'icon' => 'shield-check'] : null,
    ['route' => 'user.tickets.index', 'label' => 'Suporte', 'icon' => 'headset'],
]));
$sectionTitle = 'mb-3 font-serif text-sm font-bold uppercase tracking-wide text-bronze-100';
$card         = 'rounded-sm border border-zinc-800/60 bg-card';
$autoGrid     = 'grid grid-cols-[repeat(auto-fit,minmax(9rem,1fr))] gap-2';
?>
<div class="overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Minha Conta']) ?>

    <div class="space-y-6 p-6">

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Conta e Segurança</h2>
            <nav class="<?= e($autoGrid) ?>" aria-label="Conta e segurança">
                <?php foreach ($links as $link): ?>
                    <a href="<?= e(to($link['route'])) ?>" class="<?= e($card) ?> group flex items-center gap-3 p-3 transition-colors hover:border-brand-400 hover:bg-gradient-to-r hover:from-brand-600 hover:to-brand-400">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-bronze-500/40 bg-zinc-900 text-bronze-300 transition-colors group-hover:border-white/50 group-hover:bg-white/15 group-hover:text-white"><i data-lucide="<?= e($link['icon']) ?>" class="h-4 w-4"></i></span>
                        <span class="text-sm font-semibold leading-tight text-zinc-200 transition-colors group-hover:text-white"><?= e($link['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
        </section>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Saldo</h2>
            <?php if ($coins): ?>
                <dl class="<?= e($autoGrid) ?>">
                    <?php foreach ($coins as $coin): ?>
                        <div class="<?= e($card) ?> p-3">
                            <dt class="text-[10px] font-semibold uppercase tracking-wider text-zinc-500"><?= e($coin['name']) ?></dt>
                            <dd class="mt-1 font-serif text-2xl font-bold text-white"><?= e(is_numeric($coin['value']) ? number_format((float) $coin['value'], 0, ',', '.') : $coin['value']) ?></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            <?php else: ?>
                <p class="text-sm text-zinc-500">Nenhuma moeda configurada.</p>
            <?php endif; ?>
        </section>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Meus Personagens</h2>
            <?php if (count($characters ?? []) > 0): ?>
                <ul class="divide-y divide-zinc-800/60 rounded-sm border border-zinc-800/60">
                    <?php foreach ($characters as $character): ?>
                        <li class="flex items-center gap-3 px-3 py-3 transition-colors hover:bg-zinc-900 sm:gap-4 sm:px-4">
                            <img src="<?= e(avatar($character->Avatar)) ?>" alt="" class="h-10 w-10 shrink-0 rounded-sm bg-zinc-900 object-cover ring-1 ring-zinc-700 sm:h-12 sm:w-12" loading="lazy" />
                            <div class="min-w-0 flex-1">
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $character->Name])) ?>" class="block truncate font-serif text-base font-bold text-white transition-colors hover:text-brand-400"><?= e($character->Name) ?></a>
                                <span class="block truncate text-xs font-semibold uppercase tracking-wide text-bronze-300"><?= e($classes[$character->Class]['name'] ?? 'Personagem') ?></span>
                            </div>
                            <a href="<?= e(to('user.character.profile', ['name' => $character->Name])) ?>" class="inline-flex h-10 shrink-0 items-center gap-1.5 rounded bg-zinc-800 px-3 text-sm font-semibold text-zinc-200 transition-colors hover:bg-zinc-200 hover:text-zinc-950 sm:gap-2 sm:px-4">
                                <i data-lucide="settings" class="h-4 w-4"></i>
                                <span>Gerenciar</span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="<?= e($card) ?> flex flex-col items-center gap-3 px-6 py-12 text-center">
                    <i data-lucide="users" class="h-10 w-10 text-zinc-700"></i>
                    <p class="text-sm text-zinc-500">Você ainda não possui personagens nesta conta.</p>
                </div>
            <?php endif; ?>
        </section>

        <?php if (auth()->{config('app.vip.column')} != 0): ?>
            <section>
                <h2 class="<?= e($sectionTitle) ?>">Plano VIP</h2>
                <form action="<?= e(to('user.vip.remove')) ?>" method="POST" class="flex flex-col gap-4 rounded-sm border border-red-500/30 bg-red-500/5 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <?= csrf() ?>
                    <?= method('PATCH') ?>

                    <label for="confirm_vip_remove" class="flex cursor-pointer select-none items-start gap-3">
                        <input type="checkbox" id="confirm_vip_remove" name="confirm_vip_remove" class="mt-0.5 h-4 w-4 cursor-pointer accent-red-500" />
                        <span>
                            <span class="block text-sm font-medium text-zinc-200">Estou ciente e desejo remover meu VIP atual</span>
                            <span class="block text-xs text-zinc-400">Sua conta retornará ao plano gratuito.</span>
                            <?php if ($vipError = error('confirm_vip_remove')): ?><span class="mt-1 block text-xs text-red-400"><?= e($vipError) ?></span><?php endif; ?>
                        </span>
                    </label>

                    <button type="submit" class="inline-flex h-10 shrink-0 items-center justify-center gap-2 rounded border border-red-500/40 px-4 text-sm font-semibold text-red-400 transition-colors hover:bg-red-500 hover:text-white">
                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                        <span>Remover VIP atual</span>
                    </button>
                </form>
            </section>
        <?php endif; ?>
    </div>
</div>
