
<div class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-4 text-[#D5C3E6]">

    <div class="border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Downloads']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Baixe o cliente e os arquivos necessários para jogar.
        </p>

    </div>

    <div class="mt-5 space-y-8">

        <section>

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#9C82B2]">
                    Cliente do jogo
                </h2>

                <span class="text-xs text-[#868686]">
                    Arquivos disponíveis
                </span>

            </div>

            <?php if (count($downloads ?? []) > 0): ?>

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3">

                    <?php foreach ($downloads as $download): ?>

                        <div class="group flex min-w-0 flex-col justify-between border border-[#361e4c] bg-[#1D1029] p-3 transition-colors duration-200 hover:border-[#873BEF] hover:bg-[#241432]">

                            <div class="min-w-0">

                                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-xs font-bold uppercase text-[#873BEF]">
                                        Download
                                    </span>

                                    <span class="border border-[#361e4c] bg-[#291639] px-2 py-1 text-xs font-medium text-[#B7A0CB]">
                                        <?= e($download->size) ?> MB
                                    </span>

                                </div>

                                <h3 class="break-words text-sm font-bold text-[#EFE7F7]"
                                    title="<?= e($download->name) ?>">
                                    <?= e($download->name) ?>
                                </h3>

                                <p class="mt-3 line-clamp-4 min-h-20 text-xs leading-5 text-[#9C82B2]">
                                    <?= e($download->description) ?>
                                </p>

                            </div>

                            <div class="mt-5 border-t border-[#2E1940] pt-3">

                                <a href="<?= e($download->url) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex min-h-10 w-full items-center justify-center bg-[#6707E7] px-3 py-2.5 text-xs font-bold uppercase tracking-wide text-[#17032F] transition-colors duration-200 hover:bg-[#8637EF]">

                                    Baixar agora

                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="border border-[#361e4c] bg-[#1a0e25] px-5 py-10 text-center">

                    <p class="text-sm font-semibold text-[#EFE7F7]">
                        Nenhum download disponível
                    </p>

                    <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
                        Os arquivos do servidor aparecerão aqui quando estiverem disponíveis.
                    </p>

                </div>

            <?php endif; ?>

        </section>

        <section class="border-t border-[#361e4c] pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Requisitos de Sistema']) ?>

                <p class="text-xs leading-5 text-[#9C82B2]">
                    Confira as configurações mínimas e recomendadas para executar o jogo.
                </p>

            </div>

            <div class="min-w-0 overflow-x-auto border border-[#361e4c] bg-[#1a0e25]">

                <table class="w-full min-w-[440px] border-collapse text-left">

                    <thead class="bg-[#20112D]">

                        <tr>

                            <th class="border-b border-[#361e4c] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#873BEF]">
                                Componente
                            </th>

                            <th class="border-b border-[#361e4c] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                                Mínimo
                            </th>

                            <th class="border-b border-[#361e4c] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                                Recomendado
                            </th>

                        </tr>

                    </thead>

                    <tbody class="text-xs">

                        <tr class="transition-colors hover:bg-[#1a0e25]">

                            <td class="border-b border-[#2C193D] px-3 py-3 font-semibold text-[#EFE7F7]">
                                Processador
                            </td>

                            <td class="border-b border-[#2C193D] px-3 py-3 text-[#9C82B2]">
                                Intel Celeron 1.4 GHz
                            </td>

                            <td class="border-b border-[#2C193D] px-3 py-3 font-medium text-[#C8B3DC]">
                                Intel i3 2.0 GHz+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#1a0e25]">

                            <td class="border-b border-[#2C193D] px-3 py-3 font-semibold text-[#EFE7F7]">
                                Memória RAM
                            </td>

                            <td class="border-b border-[#2C193D] px-3 py-3 text-[#9C82B2]">
                                2 GB
                            </td>

                            <td class="border-b border-[#2C193D] px-3 py-3 font-medium text-[#C8B3DC]">
                                4 GB+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#1a0e25]">

                            <td class="border-b border-[#2C193D] px-3 py-3 font-semibold text-[#EFE7F7]">
                                Sistema
                            </td>

                            <td class="border-b border-[#2C193D] px-3 py-3 text-[#9C82B2]">
                                Windows 7
                            </td>

                            <td class="border-b border-[#2C193D] px-3 py-3 font-medium text-[#C8B3DC]">
                                Windows 10 / 11
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#1a0e25]">

                            <td class="px-3 py-3 font-semibold text-[#EFE7F7]">
                                Placa de vídeo
                            </td>

                            <td class="px-3 py-3 text-[#9C82B2]">
                                1 GB VRAM
                            </td>

                            <td class="px-3 py-3 font-medium text-[#C8B3DC]">
                                4 GB+ VRAM
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <section class="border-t border-[#361e4c] pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Drivers de Vídeo']) ?>

                <p class="text-xs leading-5 text-[#9C82B2]">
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

                    <div class="group flex min-h-28 min-w-0 flex-col items-center justify-center gap-3 border border-[#361e4c] bg-[#1D1029] p-3 text-center transition-colors duration-200 hover:border-[#873BEF] hover:bg-[#241432]">

                        <div class="flex h-12 w-full items-center justify-center">

                            <img src="<?= e(src('images/drivers/' . $driver['image'])) ?>"
                                alt="<?= e($driver['name']) ?>"
                                loading="lazy"
                                class="max-h-10 max-w-full object-contain opacity-80 transition-opacity duration-200 group-hover:opacity-100" />

                        </div>

                        <span class="text-xs font-bold uppercase tracking-wide text-[#B7A0CB] transition-colors group-hover:text-[#873BEF]">
                            <?= e($driver['name']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </div>

</div>
