<?php
/*
 * HomeClasses.vue — campeão (mais resets) de cada classe. Mesma ordem do home_handler::get_top_class: SM, BK, ELF, MG, DL.
 * Param: top (coleção $top_class entregue pela home); base = código da classe inicial, para mostrar o nome sem líder.
 */
require_once base_path('themes/muvoke/_helpers.php');

if (!config('app.top_class.active')) {
    return;
}

$bases = [0, 16, 32, 48, 64];
$cards = [];

foreach (muvoke_rows($top ?? null) as $index => $leader) {
    $cards[] = [
        'leader' => $leader ?: null,
        'art'    => src('images/top_class/' . $index . '.png'),
        'family' => muvoke_class_name($bases[$index] ?? -1),
        'label'  => $leader ? muvoke_class_name($leader->Class) : '',
    ];
}
?>
<?php if ($cards): ?>
    <section id="campeoes" class="scroll-mt-32 px-4 py-14 sm:px-6">
        <div class="mx-auto max-w-[1400px]">
            <?= view('_components.web.section-title', ['title' => 'Campeões de cada', 'gold' => 'classe', 'subtitle' => 'O personagem com mais resets em cada uma das classes do servidor.']) ?>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <?php foreach ($cards as $index => $card): ?>
                    <article class="group relative flex min-h-[320px] flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-panel transition-colors hover:border-blue-500/50">
                        <?php if ($card['art']): ?>
                            <div class="absolute inset-0 bg-cover bg-no-repeat transition-transform duration-700 [background-position:18%_center] group-hover:scale-105" style="background-image: url('<?= e($card['art']) ?>')"></div>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-[linear-gradient(180deg,rgba(17,14,10,0.7)_0%,rgba(17,14,10,0)_30%,rgba(17,14,10,0.85)_68%,var(--color-panel)_100%)]"></div>

                        <p class="relative px-5 pt-5 font-display text-xs font-extrabold uppercase text-white drop-shadow"><?= e($card['family'] ?: 'Classe ' . ($index + 1)) ?></p>

                        <div class="relative mt-auto p-5">
                            <?php if ($card['leader']): ?>
                                <?php if ($card['label'] !== ''): ?><p class="eyebrow"><?= e($card['label']) ?></p><?php endif; ?>
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $card['leader']->Name])) ?>" class="mt-1 block truncate font-display text-xl font-extrabold text-white hover:text-blue-300">
                                    <?= e($card['leader']->Name) ?>
                                </a>
                                <p class="mt-2 inline-flex items-baseline gap-1.5 rounded-full border border-blue-500/30 bg-black/50 px-3 py-1">
                                    <span class="font-display text-sm font-extrabold text-blue-400"><?= e(muvoke_money($card['leader']->resets ?? 0)) ?></span>
                                    <span class="text-[11px] text-zinc-300">resets</span>
                                </p>
                            <?php else: ?>
                                <p class="font-display text-xl font-extrabold text-zinc-400">Sem campeão</p>
                                <p class="mt-1 text-xs text-zinc-500">O topo desta classe está livre.</p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
