<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => 'Downloads']) ?>

    <div class="grid grid-cols-1 md:grid-cols-3 p-4 gap-4">
        <?php $_i = $downloads;

    if (count($_i ?? []) > 0): foreach ($downloads as $download): ?>
        <div class="p-4 rounded border border-zinc-800 bg-zinc-900/50 hover:bg-zinc-900 transition-all">
            <h2 class="text-zinc-100 font-bold tracking-tight"><?= e($download->name) ?></h2>
            <p class="text-xs text-zinc-500 mb-3"><?= e($download->description) ?></p>

            <div class="flex items-center justify-between">
                <span class="text-[10px] bg-zinc-800 px-2 py-0.5 rounded text-zinc-300"><?= e($download->size) ?> MB</span>
                <a href="<?= e($download->url) ?>" target="_blank"
                    class="relative group flex items-center gap-2 text-xs text-zinc-100 hover:text-white font-medium border border-zinc-700 p-1 rounded-md hover:bg-zinc-700">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span
                        class="absolute bottom-full mb-3 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover:block bg-zinc-950 text-[10px] text-zinc-300 px-2 py-1 rounded border border-zinc-600 shadow-xl whitespace-nowrap z-10">
                        Clique para iniciar o download
                    </span>

                    <span
                        class="absolute bottom-full z-10 -mb-1 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover:block border-8 border-transparent border-t-zinc-600"></span>
                </a>
            </div>
        </div>
        <?php endforeach;
    else: ?>
        <p class="col-span-full text-center py-4 text-zinc-600">Não há downloads disponíveis no momento.</p>
        <?php endif; ?>
    </div>

    <div class="px-4 py-6">
        <?= view('components.web.sub_title', ['title' => 'Requerimentos']) ?>
        <div class="overflow-hidden border border-zinc-800 rounded-lg">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-900 text-zinc-100 border-b border-zinc-800">
                    <tr>
                        <th class="p-3 font-semibold">Configurações</th>
                        <th class="p-3 font-semibold">Mínimo</th>
                        <th class="p-3 font-semibold">Recomendado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800">
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="p-3 font-medium text-zinc-300 text-xs uppercase">CPU</td>
                        <td class="p-3">Intel Celeron - 1.4 GHz</td>
                        <td class="p-3 text-zinc-100">Intel i3 - 2.0 GHz+</td>
                    </tr>
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="p-3 font-medium text-zinc-300 text-xs uppercase">RAM</td>
                        <td class="p-3">2GB</td>
                        <td class="p-3 text-zinc-100">4GB+</td>
                    </tr>
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="p-3 font-medium text-zinc-300 text-xs uppercase">OS</td>
                        <td class="p-3">Win 7</td>
                        <td class="p-3 text-zinc-100">Win 10+</td>
                    </tr>
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="p-3 font-medium text-zinc-300 text-xs uppercase">Video</td>
                        <td class="p-3">1GB</td>
                        <td class="p-3 text-zinc-100">4GB+</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="px-4 pb-8">
        <?= view('components.web.sub_title', ['title' => 'Drivers']) ?>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <a href="#"
                class="relative group flex flex-col items-center p-4 border border-zinc-800 rounded-lg hover:border-zinc-600 transition-all bg-zinc-900/30">
                <img src="<?= e(src('images/drivers/ati.gif')) ?>"
                    class="opacity-70 group-hover:opacity-100 transition-opacity mb-2" alt="ATI" />
                <span
                    class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 group-hover:text-zinc-100 transition-colors">
                    ATI
                </span>
            </a>
            <a href="#"
                class="relative group flex flex-col items-center p-4 border border-zinc-800 rounded-lg hover:border-zinc-600 transition-all bg-zinc-900/30">
                <img src="<?= e(src('images/drivers/intel.gif')) ?>"
                    class="opacity-70 group-hover:opacity-100 transition-opacity mb-2" alt="INTEL" />
                <span
                    class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 group-hover:text-zinc-100 transition-colors">
                    Intel
                </span>
            </a>
            <a href="#"
                class="relative group flex flex-col items-center p-4 border border-zinc-800 rounded-lg hover:border-zinc-600 transition-all bg-zinc-900/30">
                <img src="<?= e(src('images/drivers/matrox.gif')) ?>"
                    class="opacity-70 group-hover:opacity-100 transition-opacity mb-2" alt="MATROX" />
                <span
                    class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 group-hover:text-zinc-100 transition-colors">
                    Matrox
                </span>
            </a>
            <a href="#"
                class="relative group flex flex-col items-center p-4 border border-zinc-800 rounded-lg hover:border-zinc-600 transition-all bg-zinc-900/30">
                <img src="<?= e(src('images/drivers/nvidia.gif')) ?>"
                    class="opacity-70 group-hover:opacity-100 transition-opacity mb-2" alt="NVIDIA" />
                <span
                    class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 group-hover:text-zinc-100 transition-colors">
                    NVidia
                </span>
            </a>
            <a href="#"
                class="relative group flex flex-col items-center p-4 border border-zinc-800 rounded-lg hover:border-zinc-600 transition-all bg-zinc-900/30">
                <img src="<?= e(src('images/drivers/sis.gif')) ?>"
                    class="opacity-70 group-hover:opacity-100 transition-opacity mb-2" alt="SIS" />
                <span
                    class="text-[10px] font-bold uppercase tracking-widest text-zinc-500 group-hover:text-zinc-100 transition-colors">
                    SIS
                </span>
            </a>
        </div>
    </div>
</div>
