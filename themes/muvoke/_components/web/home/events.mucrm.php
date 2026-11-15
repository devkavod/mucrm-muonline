<?php
/*
 * HomeEventRankings.vue — campeões de config/events_custom.php.
 * team  → members [{ name, level, avatar }] (Dupla / Trio)
 * guild → guild { name, master, mark } (Battle Guild)
 */
require_once base_path('themes/muvoke/_helpers.php');

$boards = [];

foreach (muvoke_custom_events() as $event) {
    $size    = max($event['size'], count($event['members']));
    $members = $event['members'];

    $event['team']   = $event['type'] === 'team' ? array_map(static fn($i) => $members[$i] ?? null, range(0, max(0, $size - 1))) : [];
    $event['filled'] = $event['type'] === 'team' ? count($members) > 0 : (bool) $event['guild'];
    $event['size']   = $size;
    $boards[]        = $event;
}

$frame = 'block rounded-2xl bg-gradient-to-b from-[#ffc24a] via-[#ff8a1c] to-[#e2481a] p-[2px] shadow-[0_0_24px_rgba(255,138,28,0.3)] transition-transform hover:-translate-y-1';
$empty = 'flex h-[100px] w-[100px] items-center justify-center rounded-2xl border-2 border-dashed border-zinc-700 bg-black/30 font-display text-3xl font-extrabold text-zinc-700';
$grid  = count($boards) >= 3 ? 'lg:grid-cols-3' : (count($boards) === 2 ? 'mx-auto max-w-5xl md:grid-cols-2' : 'mx-auto max-w-xl');
?>
<?php if ($boards): ?>
    <section id="eventos-pvp" class="relative overflow-hidden border-y border-zinc-900 px-4 py-14 sm:px-6">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,rgba(239,59,36,0.14),transparent_60%)]" aria-hidden="true"></div>

        <div class="relative mx-auto max-w-[1400px]">
            <?= view('_components.web.section-title', ['title' => 'Campeões dos', 'gold' => 'eventos', 'subtitle' => 'Os vencedores das arenas PvP e das batalhas entre guilds.']) ?>

            <div class="grid gap-5 <?= e($grid) ?>">
                <?php foreach ($boards as $board): ?>
                    <article class="card relative flex flex-col overflow-hidden px-5 pb-7 pt-5 text-center transition-colors hover:border-blue-500/40">
                        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_50%_0%,rgba(255,138,28,0.22),transparent_70%)]" aria-hidden="true"></div>

                        <div class="relative text-left">
                            <h3 class="font-display text-lg font-extrabold uppercase tracking-wide text-white"><?= e($board['title']) ?></h3>
                            <?php if ($board['mode'] !== ''): ?>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-zinc-500"><?= e($board['mode']) ?></p>
                            <?php endif; ?>
                        </div>

                        <div class="relative mx-auto mt-6 w-fit">
                            <?php if ($board['type'] === 'team'): ?>
                                <!-- Dupla / Trio: um quadro por personagem -->
                                <div class="flex flex-wrap items-start justify-center gap-2.5">
                                    <?php foreach ($board['team'] as $member): ?>
                                        <?php if ($member): ?>
                                            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $member['name']])) ?>" class="group w-[100px]" title="<?= e($member['name']) ?>">
                                                <span class="<?= $frame ?>">
                                                    <span class="block h-24 w-24 overflow-hidden rounded-[14px] bg-panel">
                                                        <?php if ($member['avatar']): ?>
                                                            <img src="<?= e($member['avatar']) ?>" alt="<?= e($member['name']) ?>" class="h-full w-full object-cover" />
                                                        <?php endif; ?>
                                                    </span>
                                                </span>
                                                <span class="mt-2 block truncate text-sm font-bold text-white group-hover:text-blue-300"><?= e($member['name']) ?></span>
                                                <?php if ($member['level']): ?><span class="block text-[11px] text-zinc-500">Lv. <?= e($member['level']) ?></span><?php endif; ?>
                                            </a>
                                        <?php else: ?>
                                            <div class="w-[100px]">
                                                <div class="<?= $empty ?>">?</div>
                                                <span class="mt-2 block text-sm font-bold text-zinc-600">—</span>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <!-- Battle Guild: brasão da guild -->
                                <?php if ($board['guild']): ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $board['guild']['name']])) ?>" class="group block" title="<?= e($board['guild']['name']) ?>">
                                        <span class="<?= $frame ?>">
                                            <span class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-[14px] bg-panel">
                                                <?= muvoke_mark($board['guild']['mark'], 'h-24 w-24', 96) ?>
                                            </span>
                                        </span>
                                    </a>
                                <?php else: ?>
                                    <div class="<?= $empty ?>">?</div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                        <?php if ($board['type'] === 'guild' && $board['guild']): ?>
                            <p class="eyebrow relative mt-5">Guild campeã</p>
                            <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $board['guild']['name']])) ?>" class="relative mt-1 block truncate font-display text-xl font-extrabold text-white hover:text-blue-300"><?= e($board['guild']['name']) ?></a>
                            <?php if ($board['guild']['master'] !== ''): ?>
                                <p class="relative mt-0.5 truncate text-xs text-zinc-500">GM <?= e($board['guild']['master']) ?></p>
                            <?php endif; ?>
                        <?php elseif ($board['filled']): ?>
                            <p class="eyebrow relative mt-5"><?= $board['size'] === 3 ? 'Trio campeão' : 'Dupla campeã' ?></p>
                        <?php else: ?>
                            <p class="eyebrow relative mt-5 !text-zinc-500">Aguardando campeão</p>
                            <p class="relative mt-1 text-sm text-zinc-500">O próximo vencedor aparece aqui.</p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
