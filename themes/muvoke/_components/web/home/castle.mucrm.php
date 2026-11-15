<?php
/* HomeCastle.vue — dono do Castle Siege (plug castle_siege::home@index) + próxima batalha (config). */
require_once base_path('themes/muvoke/_helpers.php');

if (!config('app.castle_siege.active')) {
    return;
}

$castle     = plug('castle_siege::home@index');
$next       = (string) config('app.castle_siege.next_battle', '');
$background = src('images/gate-wallpaper.png');
$mark       = $castle ? muvoke_mark($castle->G_Mark, 'h-32 w-32', 128) : '';
?>
<section id="castle-siege" class="scroll-mt-32 px-4 py-8 sm:px-6">
    <div class="relative mx-auto max-w-[1400px] overflow-hidden rounded-2xl border border-blue-500/30 bg-panel shadow-[0_0_60px_-20px_rgba(255,120,28,0.35)]">
        <?php if ($background): ?>
            <div class="absolute inset-0 bg-cover bg-center opacity-50" style="background-image: url('<?= e($background) ?>')"></div>
        <?php endif; ?>
        <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,9,7,0.96)_0%,rgba(11,9,7,0.82)_50%,rgba(11,9,7,0.45)_100%)]"></div>
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_18%_50%,rgba(255,120,28,0.18),transparent_45%)]"></div>

        <div class="relative grid items-center gap-8 p-8 sm:p-12 lg:grid-cols-[auto_1fr_auto] lg:gap-12">
            <div class="mx-auto flex h-44 w-44 shrink-0 items-center justify-center rounded-3xl border border-blue-400/40 bg-black/50 shadow-[0_0_40px_-6px_rgba(255,120,28,0.5)] lg:mx-0">
                <?php if ($mark !== ''): ?>
                    <?= $mark ?>
                <?php else: ?>
                    <i data-lucide="crown" class="h-[72px] w-[72px] text-blue-400/60" stroke-width="1.2"></i>
                <?php endif; ?>
            </div>

            <div class="text-center lg:text-left">
                <p class="eyebrow">Castle Siege · <?= $castle ? 'Dono do castelo' : 'Trono vago' ?></p>

                <?php if ($castle): ?>
                    <h2 class="display text-gold mt-3 break-words text-5xl sm:text-6xl"><?= e($castle->OWNER_GUILD) ?></h2>
                    <p class="mt-4 flex items-center justify-center gap-2.5 text-sm text-zinc-300 lg:justify-start">
                        <img src="<?= e(avatar($castle->Avatar)) ?>" alt="" class="h-8 w-8 rounded-lg border border-zinc-700 object-cover" />
                        Guild Master
                        <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>" class="font-display font-extrabold text-white hover:text-blue-300"><?= e($castle->G_Master) ?></a>
                    </p>
                    <div class="mt-7 flex flex-wrap justify-center gap-3 lg:justify-start">
                        <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $castle->OWNER_GUILD])) ?>" class="btn-primary btn-sm">Ver guild</a>
                        <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $castle->G_Master])) ?>" class="btn-ghost btn-sm">Ver Guild Master</a>
                    </div>
                <?php else: ?>
                    <h2 class="display mt-3 text-5xl sm:text-6xl">O trono está <span class="text-gold">vago</span></h2>
                    <p class="mt-4 max-w-lg text-sm text-zinc-300">Nenhuma guild domina o castelo neste momento. Reúna sua guild e conquiste o trono na próxima batalha.</p>
                <?php endif; ?>
            </div>

            <?php if ($next !== ''): ?>
                <div class="mx-auto w-full max-w-xs rounded-2xl border border-zinc-800 bg-black/55 p-6 text-center backdrop-blur-sm lg:mx-0 lg:w-64">
                    <p class="font-display text-[11px] font-extrabold uppercase tracking-[0.12em] text-zinc-400">Próxima batalha</p>
                    <p class="mt-1.5 font-display text-2xl font-extrabold text-white"><?= e($next) ?></p>
                    <p class="mt-2 text-xs text-zinc-500">Prepare sua guild</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
