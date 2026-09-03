<div class="rounded-md border border-zinc-900 bg-zinc-950 font-sans select-none overflow-hidden">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Downloads']) ?>
    </div>

    <div class="p-3">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
            <?php if (count($downloads ?? []) > 0): foreach ($downloads as $download): ?>
                <div class="rounded-md border border-zinc-900 bg-zinc-900/90 p-3 flex flex-col justify-between hover:border-zinc-800 transition-colors">
                    <div class="space-y-1">
                        <h2 class="text-white font-semibold text-xs truncate"><?= e($download->name) ?></h2>
                        <p class="text-xs text-zinc-500 line-clamp-2"><?= e($download->description) ?></p>
                    </div>

                    <div class="mt-3 pt-2.5 border-t border-zinc-850 flex items-center justify-between">
                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-zinc-950 border border-zinc-850 text-zinc-400">
                            <?= e($download->size) ?> MB
                        </span>

                        <a href="<?= e($download->url) ?>" target="_blank"
                            class="flex items-center gap-1.5 px-3 py-1 rounded bg-blue-600 hover:bg-blue-500 text-white text-xs font-semibold uppercase tracking-wider transition-colors">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i>
                            <span>Baixar</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="col-span-full py-8 text-center rounded-md border border-dashed border-zinc-900">
                    <p class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Não há downloads disponíveis no momento</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="px-3 pb-3 space-y-2">
        <div class="px-1 pt-2">
            <?= view('_components.web.sub_title', ['title' => 'Requisitos de Sistema']) ?>
        </div>

        <div class="rounded-md border border-zinc-900 bg-zinc-950 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-zinc-900/40 border-b border-zinc-900">
                    <tr>
                        <th class="px-3.5 py-2 text-xs font-semibold text-zinc-400 uppercase tracking-wider">Item</th>
                        <th class="px-3.5 py-2 text-xs font-semibold text-zinc-400 uppercase tracking-wider">Mínimo</th>
                        <th class="px-3.5 py-2 text-xs font-semibold text-zinc-400 uppercase tracking-wider">Recomendado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-900 text-xs">
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="px-3.5 py-2.5 font-semibold text-zinc-400 uppercase">CPU</td>
                        <td class="px-3.5 py-2.5 text-zinc-300">Intel Celeron 1.4 GHz</td>
                        <td class="px-3.5 py-2.5 font-semibold text-white">Intel i3 2.0 GHz+</td>
                    </tr>
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="px-3.5 py-2.5 font-semibold text-zinc-400 uppercase">RAM</td>
                        <td class="px-3.5 py-2.5 text-zinc-300">2 GB</td>
                        <td class="px-3.5 py-2.5 font-semibold text-white">4 GB+</td>
                    </tr>
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="px-3.5 py-2.5 font-semibold text-zinc-400 uppercase">OS</td>
                        <td class="px-3.5 py-2.5 text-zinc-300">Windows 7</td>
                        <td class="px-3.5 py-2.5 font-semibold text-white">Windows 10 / 11</td>
                    </tr>
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="px-3.5 py-2.5 font-semibold text-zinc-400 uppercase">Vídeo</td>
                        <td class="px-3.5 py-2.5 text-zinc-300">1 GB VRAM</td>
                        <td class="px-3.5 py-2.5 font-semibold text-white">4 GB+ VRAM</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="px-3 pb-3 space-y-2">
        <div class="px-1 pt-2">
            <?= view('_components.web.sub_title', ['title' => 'Drivers de Vídeo']) ?>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-2">
            <a href="#" target="_blank"
                class="flex flex-col items-center justify-center p-3 rounded-md border border-zinc-900 bg-zinc-900/90 hover:border-zinc-800 hover:bg-zinc-900 transition-colors">
                <img src="<?= e(src('images/drivers/ati.gif')) ?>" class="h-6 object-contain mb-2 opacity-80" alt="AMD / ATI" />
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">AMD / ATI</span>
            </a>
            <a href="#" target="_blank"
                class="flex flex-col items-center justify-center p-3 rounded-md border border-zinc-900 bg-zinc-900/90 hover:border-zinc-800 hover:bg-zinc-900 transition-colors">
                <img src="<?= e(src('images/drivers/intel.gif')) ?>" class="h-6 object-contain mb-2 opacity-80" alt="Intel" />
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Intel</span>
            </a>
            <a href="#" target="_blank"
                class="flex flex-col items-center justify-center p-3 rounded-md border border-zinc-900 bg-zinc-900/90 hover:border-zinc-800 hover:bg-zinc-900 transition-colors">
                <img src="<?= e(src('images/drivers/matrox.gif')) ?>" class="h-6 object-contain mb-2 opacity-80" alt="Matrox" />
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">Matrox</span>
            </a>
            <a href="#" target="_blank"
                class="flex flex-col items-center justify-center p-3 rounded-md border border-zinc-900 bg-zinc-900/90 hover:border-zinc-800 hover:bg-zinc-900 transition-colors">
                <img src="<?= e(src('images/drivers/nvidia.gif')) ?>" class="h-6 object-contain mb-2 opacity-80" alt="NVIDIA" />
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">NVIDIA</span>
            </a>
            <a href="#" target="_blank"
                class="flex flex-col items-center justify-center p-3 rounded-md border border-zinc-900 bg-zinc-900/90 hover:border-zinc-800 hover:bg-zinc-900 transition-colors">
                <img src="<?= e(src('images/drivers/sis.gif')) ?>" class="h-6 object-contain mb-2 opacity-80" alt="SiS" />
                <span class="text-xs font-semibold text-zinc-400 uppercase tracking-wider">SiS</span>
            </a>
        </div>
    </div>
</div>