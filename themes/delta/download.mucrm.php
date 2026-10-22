
<div class="min-w-0 border border-[#3C3C39] bg-[#252424] p-4 text-[#C5C6BE]">

    <?= view('_components.web.title', ['title' => 'Downloads']) ?>

    <div class="mt-5 space-y-8">

        <section>

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9D9D9D]">
                    Cliente do jogo
                </h2>

                <span class="text-xs text-[#868686]">
                    Arquivos disponíveis
                </span>

            </div>

            <?php if (count($downloads ?? []) > 0): ?>

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3">

                    <?php foreach ($downloads as $download): ?>

                        <div class="group flex min-w-0 flex-col justify-between border border-[#403F3F] bg-[#1A1919] p-3 transition-colors duration-200 hover:border-[#0D74BC] hover:bg-[#201F1F]">

                            <div class="min-w-0">

                                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-xs font-bold uppercase text-[#BAD8ED]">
                                        Download
                                    </span>

                                    <span class="border border-[#3C3C39] bg-[#292929] px-2 py-1 text-xs font-medium text-[#B5B5B5]">
                                        <?= e($download->size) ?> MB
                                    </span>

                                </div>

                                <h3 class="break-words text-sm font-bold text-white"
                                    title="<?= e($download->name) ?>">
                                    <?= e($download->name) ?>
                                </h3>

                                <p class="mt-3 line-clamp-4 min-h-20 text-xs leading-5 text-[#9D9D9D]">
                                    <?= e($download->description) ?>
                                </p>

                            </div>

                            <div class="mt-5 border-t border-[#353535] pt-3">

                                <a href="<?= e($download->url) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex min-h-10 w-full items-center justify-center bg-[#044573] px-3 py-2.5 text-xs font-bold uppercase tracking-wide text-white transition-colors duration-200 hover:bg-[#1167A4]">

                                    Baixar agora

                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="border border-[#3C3C39] bg-[#171717] px-5 py-10 text-center">

                    <p class="text-sm font-semibold text-white">
                        Nenhum download disponível
                    </p>

                    <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                        Os arquivos do servidor aparecerão aqui quando estiverem disponíveis.
                    </p>

                </div>

            <?php endif; ?>

        </section>

        <section class="border-t border-[#3C3C39] pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Requisitos de Sistema']) ?>

                <p class="text-xs leading-5 text-[#9D9D9D]">
                    Confira as configurações mínimas e recomendadas para executar o jogo.
                </p>

            </div>

            <div class="min-w-0 overflow-x-auto border border-[#3C3C39] bg-[#171717]">

                <table class="w-full min-w-[440px] border-collapse text-left">

                    <thead class="bg-[#101010]">

                        <tr>

                            <th class="border-b border-[#3C3C39] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#BAD8ED]">
                                Componente
                            </th>

                            <th class="border-b border-[#3C3C39] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                Mínimo
                            </th>

                            <th class="border-b border-[#3C3C39] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
                                Recomendado
                            </th>

                        </tr>

                    </thead>

                    <tbody class="text-xs">

                        <tr class="transition-colors hover:bg-[#252424]">

                            <td class="border-b border-[#303030] px-3 py-3 font-semibold text-white">
                                Processador
                            </td>

                            <td class="border-b border-[#303030] px-3 py-3 text-[#A3A3A3]">
                                Intel Celeron 1.4 GHz
                            </td>

                            <td class="border-b border-[#303030] px-3 py-3 font-medium text-[#D5D5D5]">
                                Intel i3 2.0 GHz+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#252424]">

                            <td class="border-b border-[#303030] px-3 py-3 font-semibold text-white">
                                Memória RAM
                            </td>

                            <td class="border-b border-[#303030] px-3 py-3 text-[#A3A3A3]">
                                2 GB
                            </td>

                            <td class="border-b border-[#303030] px-3 py-3 font-medium text-[#D5D5D5]">
                                4 GB+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#252424]">

                            <td class="border-b border-[#303030] px-3 py-3 font-semibold text-white">
                                Sistema
                            </td>

                            <td class="border-b border-[#303030] px-3 py-3 text-[#A3A3A3]">
                                Windows 7
                            </td>

                            <td class="border-b border-[#303030] px-3 py-3 font-medium text-[#D5D5D5]">
                                Windows 10 / 11
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#252424]">

                            <td class="px-3 py-3 font-semibold text-white">
                                Placa de vídeo
                            </td>

                            <td class="px-3 py-3 text-[#A3A3A3]">
                                1 GB VRAM
                            </td>

                            <td class="px-3 py-3 font-medium text-[#D5D5D5]">
                                4 GB+ VRAM
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <section class="border-t border-[#3C3C39] pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Drivers de Vídeo']) ?>

                <p class="text-xs leading-5 text-[#9D9D9D]">
                    Identifique o fabricante da sua placa de vídeo para obter os drivers compatíveis.
                </p>

            </div>

            <?php
            $drivers = [
                ['name' => 'AMD / ATI', 'image' => 'ati.gif'],
                ['name' => 'Intel', 'image' => 'intel.gif'],
                ['name' => 'Matrox', 'image' => 'matrox.gif'],
                ['name' => 'NVIDIA', 'image' => 'nvidia.gif'],
                ['name' => 'SiS', 'image' => 'sis.gif'],
            ];
            ?>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-5">

                <?php foreach ($drivers as $driver): ?>

                    <div class="group flex min-h-28 min-w-0 flex-col items-center justify-center gap-3 border border-[#403F3F] bg-[#1A1919] p-3 text-center transition-colors duration-200 hover:border-[#0D74BC] hover:bg-[#201F1F]">

                        <div class="flex h-12 w-full items-center justify-center">

                            <img src="<?= e(src('images/drivers/' . $driver['image'])) ?>"
                                alt="<?= e($driver['name']) ?>"
                                loading="lazy"
                                class="max-h-10 max-w-full object-contain opacity-80 transition-opacity duration-200 group-hover:opacity-100" />

                        </div>

                        <span class="text-xs font-bold uppercase tracking-wide text-[#B5B5B5] transition-colors group-hover:text-[#BAD8ED]">
                            <?= e($driver['name']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </div>

</div>
