
<div class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-4 text-[#3B332C]">

    <?= view('_components.web.title', ['title' => 'Downloads']) ?>

    <div class="mt-5 space-y-8">

        <section>

            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <h2 class="text-sm font-semibold uppercase tracking-wide text-[#7C7268]">
                    Cliente do jogo
                </h2>

                <span class="text-xs text-[#868686]">
                    Arquivos disponíveis
                </span>

            </div>

            <?php if (count($downloads ?? []) > 0): ?>

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3">

                    <?php foreach ($downloads as $download): ?>

                        <div class="group flex min-w-0 flex-col justify-between border border-[#E0D8CB] bg-[#FBF9F6] p-3 transition-colors duration-200 hover:border-[#B3261E] hover:bg-[#F6F2EC]">

                            <div class="min-w-0">

                                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">

                                    <span class="text-xs font-bold uppercase text-[#B3261E]">
                                        Download
                                    </span>

                                    <span class="border border-[#E4DDD2] bg-[#F3EDE4] px-2 py-1 text-xs font-medium text-[#5C5249]">
                                        <?= e($download->size) ?> MB
                                    </span>

                                </div>

                                <h3 class="break-words text-sm font-bold text-[#2A211B]"
                                    title="<?= e($download->name) ?>">
                                    <?= e($download->name) ?>
                                </h3>

                                <p class="mt-3 line-clamp-4 min-h-20 text-xs leading-5 text-[#7C7268]">
                                    <?= e($download->description) ?>
                                </p>

                            </div>

                            <div class="mt-5 border-t border-[#EAE4DA] pt-3">

                                <a href="<?= e($download->url) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex min-h-10 w-full items-center justify-center bg-[#B3832F] px-3 py-2.5 text-xs font-bold uppercase tracking-wide text-[#2A1A08] transition-colors duration-200 hover:bg-[#C99A43]">

                                    Baixar agora

                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="border border-[#E4DDD2] bg-[#FFFFFF] px-5 py-10 text-center">

                    <p class="text-sm font-semibold text-[#2A211B]">
                        Nenhum download disponível
                    </p>

                    <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                        Os arquivos do servidor aparecerão aqui quando estiverem disponíveis.
                    </p>

                </div>

            <?php endif; ?>

        </section>

        <section class="border-t border-[#E4DDD2] pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Requisitos de Sistema']) ?>

                <p class="text-xs leading-5 text-[#7C7268]">
                    Confira as configurações mínimas e recomendadas para executar o jogo.
                </p>

            </div>

            <div class="min-w-0 overflow-x-auto border border-[#E4DDD2] bg-[#FFFFFF]">

                <table class="w-full min-w-[440px] border-collapse text-left">

                    <thead class="bg-[#FAF7F2]">

                        <tr>

                            <th class="border-b border-[#E4DDD2] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#B3261E]">
                                Componente
                            </th>

                            <th class="border-b border-[#E4DDD2] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#7C7268]">
                                Mínimo
                            </th>

                            <th class="border-b border-[#E4DDD2] px-3 py-3 text-xs font-semibold uppercase tracking-wide text-[#7C7268]">
                                Recomendado
                            </th>

                        </tr>

                    </thead>

                    <tbody class="text-xs">

                        <tr class="transition-colors hover:bg-[#FFFFFF]">

                            <td class="border-b border-[#ECE6DC] px-3 py-3 font-semibold text-[#2A211B]">
                                Processador
                            </td>

                            <td class="border-b border-[#ECE6DC] px-3 py-3 text-[#7C7268]">
                                Intel Celeron 1.4 GHz
                            </td>

                            <td class="border-b border-[#ECE6DC] px-3 py-3 font-medium text-[#4A4038]">
                                Intel i3 2.0 GHz+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#FFFFFF]">

                            <td class="border-b border-[#ECE6DC] px-3 py-3 font-semibold text-[#2A211B]">
                                Memória RAM
                            </td>

                            <td class="border-b border-[#ECE6DC] px-3 py-3 text-[#7C7268]">
                                2 GB
                            </td>

                            <td class="border-b border-[#ECE6DC] px-3 py-3 font-medium text-[#4A4038]">
                                4 GB+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#FFFFFF]">

                            <td class="border-b border-[#ECE6DC] px-3 py-3 font-semibold text-[#2A211B]">
                                Sistema
                            </td>

                            <td class="border-b border-[#ECE6DC] px-3 py-3 text-[#7C7268]">
                                Windows 7
                            </td>

                            <td class="border-b border-[#ECE6DC] px-3 py-3 font-medium text-[#4A4038]">
                                Windows 10 / 11
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-[#FFFFFF]">

                            <td class="px-3 py-3 font-semibold text-[#2A211B]">
                                Placa de vídeo
                            </td>

                            <td class="px-3 py-3 text-[#7C7268]">
                                1 GB VRAM
                            </td>

                            <td class="px-3 py-3 font-medium text-[#4A4038]">
                                4 GB+ VRAM
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <section class="border-t border-[#E4DDD2] pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Drivers de Vídeo']) ?>

                <p class="text-xs leading-5 text-[#7C7268]">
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

                    <div class="group flex min-h-28 min-w-0 flex-col items-center justify-center gap-3 border border-[#E0D8CB] bg-[#FBF9F6] p-3 text-center transition-colors duration-200 hover:border-[#B3261E] hover:bg-[#F6F2EC]">

                        <div class="flex h-12 w-full items-center justify-center">

                            <img src="<?= e(src('images/drivers/' . $driver['image'])) ?>"
                                alt="<?= e($driver['name']) ?>"
                                loading="lazy"
                                class="max-h-10 max-w-full object-contain opacity-80 transition-opacity duration-200 group-hover:opacity-100" />

                        </div>

                        <span class="text-xs font-bold uppercase tracking-wide text-[#5C5249] transition-colors group-hover:text-[#B3261E]">
                            <?= e($driver['name']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </div>

</div>
