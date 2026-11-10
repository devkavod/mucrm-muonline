<?php
/*
 * Top Class: líder de resets de cada classe, 1 por vez no Swiper. Sem autoplay: só troca quando o visitante clica.
 * $top_class vem do home_handler na ordem SM, BK, Elf, MG, DL (a collection renumera as chaves para 0..4),
 * a mesma ordem das artes em images/top_class/{0..4}.png. A arte tem o personagem à esquerda.
 */
$labels  = ['Soul Master', 'Blade Knight', 'Muse Elf', 'Magic Gladiator', 'Dark Lord'];
$classes = [];
$leaders = is_object($top_class ?? null) && method_exists($top_class, 'get_items') ? $top_class->get_items() : (array) ($top_class ?? []);

foreach (array_values($leaders) as $index => $leader) {
    $fallback  = $labels[$index] ?? 'Classe';
    $classes[] = [
        'art'    => $index,
        'label'  => $leader ? (string) (config('character.classes.' . $leader->Class . '.name') ?: $fallback) : $fallback,
        'leader' => $leader,
    ];
}

$arrow   = 'flex h-9 w-9 items-center justify-center bg-surface/70 text-zinc-200 transition-colors hover:bg-surface hover:text-brand-400';
$options = [
    'loop'  => count($classes) > 1,
    'speed' => 500,
];
?>
<?php if ($classes): ?>
    <section class="flex min-w-0 flex-col rounded-sm border border-zinc-800/60 bg-zinc-950" data-slider="<?= e(json_encode($options)) ?>">
        <?= view('_components.web.panel-head', ['title' => 'Top Class', 'deco' => 'crown']) ?>

        <div class="flex flex-1 p-2">
            <div class="swiper relative w-full overflow-hidden">
                <div class="swiper-wrapper relative z-10 flex h-full w-full transition-transform ease-[cubic-bezier(.22,.61,.36,1)]">
                    <?php foreach ($classes as $class): ?>
                        <?php $leader = $class['leader']; ?>
                        <article class="group swiper-slide relative h-auto w-full shrink-0">
                            <div class="relative flex h-full min-h-[300px] overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950">
                                <img src="<?= e(src('images/top_class/background.jpg')) ?>" alt="" class="pointer-events-none absolute inset-0 h-full w-full object-cover object-left" />
                                <img src="<?= e(src('images/top_class/' . $class['art'] . '.png')) ?>" alt="" class="pointer-events-none absolute inset-0 h-full w-full origin-left object-cover object-left transition duration-700 group-[.swiper-slide-active]:scale-105" />
                                <span class="pointer-events-none absolute inset-0 bg-gradient-to-l from-zinc-950 via-zinc-950/75 to-transparent"></span>
                                <span class="pointer-events-none absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-zinc-950/80 to-transparent"></span>

                                <div class="relative z-10 ml-auto flex w-full flex-col justify-between gap-5 p-5 sm:w-[55%]">
                                    <div class="flex items-center justify-end gap-3 text-right">
                                        <span class="min-w-0">
                                            <span class="block text-[11px] font-semibold uppercase tracking-wider text-bronze-300">Líder da classe</span>
                                            <span class="block truncate font-serif text-lg font-bold uppercase leading-tight text-bronze-50"><?= e($class['label']) ?></span>
                                        </span>
                                        <img src="<?= e(src('images/top_class/' . $class['art'] . '-icon.png')) ?>" alt="" class="h-12 w-12 shrink-0 object-contain drop-shadow-logo" />
                                    </div>

                                    <?php if ($leader): ?>
                                        <div class="flex flex-col items-end gap-3 text-right">
                                            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $leader->Name])) ?>" class="flex min-w-0 max-w-full items-center gap-3">
                                                <span class="min-w-0 truncate font-serif text-2xl font-bold text-white drop-shadow-text transition-colors hover:text-brand-400"><?= e($leader->Name) ?></span>
                                                <img src="<?= e(avatar($leader->Avatar)) ?>" alt="" class="h-14 w-14 shrink-0 rounded-sm border border-bronze-500/40 object-cover" />
                                            </a>
                                            <div class="flex items-center gap-4">
                                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $leader->Name])) ?>" class="text-xs font-medium text-bronze-300 underline underline-offset-4 transition-colors hover:text-white">ver perfil</a>
                                                <span class="rounded-sm border border-zinc-800/60 bg-surface/80 px-3 py-2">
                                                    <span class="block font-serif text-lg font-bold leading-none text-white"><?= e(number_format((float) ($leader->resets ?? 0), 0, ',', '.')) ?></span>
                                                    <span class="mt-1 block text-[10px] font-semibold uppercase tracking-wider text-bronze-300">Resets</span>
                                                </span>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <p class="text-right text-xs font-semibold uppercase tracking-wider text-zinc-500">Sem registros para esta classe</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between gap-3 border-t border-zinc-800/60 px-2 py-2">
            <button type="button" data-slider-prev class="<?= e($arrow) ?>" aria-label="Classe anterior"><i data-lucide="arrow-left" class="h-5 w-5"></i></button>
            <div data-slider-dots class="flex items-center gap-2.5"></div>
            <button type="button" data-slider-next class="<?= e($arrow) ?>" aria-label="Próxima classe"><i data-lucide="arrow-right" class="h-5 w-5"></i></button>
        </div>
    </section>
<?php endif; ?>
