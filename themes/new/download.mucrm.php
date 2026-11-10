<?php
$requirements = [
    ['icon' => 'cpu', 'item' => 'Processador', 'min' => 'Intel Celeron 1.4 GHz', 'best' => 'Intel i3 2.0 GHz+'],
    ['icon' => 'memory-stick', 'item' => 'Memória RAM', 'min' => '2 GB', 'best' => '4 GB+'],
    ['icon' => 'monitor', 'item' => 'Sistema', 'min' => 'Windows 7', 'best' => 'Windows 10 / 11'],
    ['icon' => 'gamepad-2', 'item' => 'Vídeo', 'min' => '1 GB VRAM', 'best' => '4 GB+ VRAM'],
];
$drivers = [
    ['name' => 'AMD / ATI', 'image' => 'ati', 'url' => 'https://www.amd.com/pt/support/download/drivers.html'],
    ['name' => 'Intel', 'image' => 'intel', 'url' => 'https://www.intel.com.br/content/www/br/pt/download-center/home.html'],
    ['name' => 'Matrox', 'image' => 'matrox', 'url' => 'https://video.matrox.com/en/apps/drivers/home'],
    ['name' => 'NVIDIA', 'image' => 'nvidia', 'url' => 'https://www.nvidia.com/pt-br/drivers/'],
    ['name' => 'SiS', 'image' => 'sis', 'url' => 'https://www.sis.com/'],
];
$sectionTitle = 'mb-3 font-serif text-sm font-bold uppercase tracking-wide text-bronze-100';
$card         = 'rounded-sm border border-zinc-800/60 bg-card';
?>
<div class="overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Downloads']) ?>

    <div class="space-y-6 p-6">
        <section>
            <h2 class="<?= e($sectionTitle) ?>">Cliente do Jogo</h2>

            <?php if (count($downloads ?? []) > 0): ?>
                <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                    <?php foreach ($downloads as $download): ?>
                        <li class="<?= e($card) ?> flex flex-col gap-4 p-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-bronze-500/40 bg-zinc-900 text-bronze-300"><i data-lucide="hard-drive-download" class="h-6 w-6"></i></span>
                                <div class="min-w-0">
                                    <h3 class="truncate font-serif text-lg font-bold text-white"><?= e($download->name) ?></h3>
                                    <p class="line-clamp-2 text-xs text-zinc-500"><?= e($download->description) ?></p>
                                </div>
                            </div>
                            <div class="mt-auto flex items-center justify-between gap-3">
                                <span class="text-xs font-medium text-zinc-400"><?= $download->version ? e($download->version) . ' · ' : '' ?><?= e($download->size) ?> MB</span>
                                <a href="<?= e($download->url) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center gap-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 px-6 text-sm font-semibold text-white transition-colors hover:from-brand-500 hover:to-brand-300">
                                    <i data-lucide="download" class="h-4 w-4"></i>
                                    <span>Baixar</span>
                                </a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <div class="<?= e($card) ?> flex flex-col items-center gap-3 px-6 py-14 text-center">
                    <i data-lucide="hard-drive-download" class="h-10 w-10 text-zinc-700"></i>
                    <p class="text-sm text-zinc-500">Não há downloads disponíveis no momento.</p>
                </div>
            <?php endif; ?>
        </section>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Requisitos de Sistema</h2>
            <ul class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-4">
                <?php foreach ($requirements as $requirement): ?>
                    <li class="<?= e($card) ?> p-4">
                        <div class="flex items-center gap-2 text-bronze-300">
                            <i data-lucide="<?= e($requirement['icon']) ?>" class="h-4 w-4"></i>
                            <span class="text-xs font-semibold uppercase tracking-wider"><?= e($requirement['item']) ?></span>
                        </div>
                        <p class="mt-3 text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Mínimo</p>
                        <p class="text-sm text-zinc-300"><?= e($requirement['min']) ?></p>
                        <p class="mt-2 text-[10px] font-semibold uppercase tracking-wider text-brand-400">Recomendado</p>
                        <p class="text-sm font-semibold text-white"><?= e($requirement['best']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <section>
            <h2 class="<?= e($sectionTitle) ?>">Drivers de Vídeo</h2>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5">
                <?php foreach ($drivers as $driver): ?>
                    <a href="<?= e($driver['url']) ?>" target="_blank" rel="noopener noreferrer" class="<?= e($card) ?> group flex flex-col items-center gap-2 p-4 transition-colors hover:border-brand-500/50">
                        <img src="<?= e(src('images/drivers/' . $driver['image'] . '.gif')) ?>" alt="" class="h-7 object-contain" loading="lazy" />
                        <span class="text-xs font-semibold uppercase tracking-wider text-zinc-300 transition-colors group-hover:text-brand-400"><?= e($driver['name']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</div>
