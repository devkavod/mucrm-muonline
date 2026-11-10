<?php
/*
 * Campeões de Eventos da home: cards escritos um a um (cada um com seu próprio fundo).
 * Só os dados (título e vencedores) vêm de config/events_custom.php via events_handler::champion('chave').
 */
use MUCRM\http\web\handlers\events_handler;

$trioPvp  = events_handler::champion('trio_pvp');
$duplaPvp = events_handler::champion('dupla_pvp');
$cardBox  = 'relative flex min-h-[194px] flex-col items-center overflow-hidden rounded-sm border border-zinc-800/60 bg-card px-4 py-5 text-center';
$cardArt  = 'pointer-events-none absolute -left-8 -top-2 h-[210px] w-auto max-w-none opacity-25';
$cardName = 'relative font-serif text-base font-bold uppercase tracking-wide text-bronze-100';
?>
<section>
    <div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
        <?= view('_components.web.panel-head', ['title' => 'Campeões de Eventos', 'link' => to('rankings'), 'link_label' => 'ver rankings']) ?>
    </div>

    <div class="mt-2 grid grid-cols-1 gap-2 rounded-sm border border-zinc-800/60 bg-zinc-950 p-2 sm:grid-cols-2">
        <article class="<?= e($cardBox) ?>">
            <img src="<?= e(src('images/top_class/3.png')) ?>" alt="" class="<?= e($cardArt) ?>" loading="lazy" />
            <h3 class="<?= e($cardName) ?>"><?= e($trioPvp['title'] ?: 'Trio PvP') ?></h3>
            <div class="relative mt-4 flex flex-wrap justify-center gap-2">
                <?php foreach ($trioPvp['winners'] as $winner): ?>
                    <?= view('_components.web.champion-slot', ['winner' => $winner, 'type' => $trioPvp['type'], 'size' => 'md']) ?>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="<?= e($cardBox) ?>">
            <img src="<?= e(src('images/top_class/1.png')) ?>" alt="" class="<?= e($cardArt) ?>" loading="lazy" />
            <h3 class="<?= e($cardName) ?>"><?= e($duplaPvp['title'] ?: 'Dupla PvP') ?></h3>
            <div class="relative mt-4 flex flex-wrap justify-center gap-2">
                <?php foreach ($duplaPvp['winners'] as $winner): ?>
                    <?= view('_components.web.champion-slot', ['winner' => $winner, 'type' => $duplaPvp['type'], 'size' => 'md']) ?>
                <?php endforeach; ?>
            </div>
        </article>
    </div>
</section>
