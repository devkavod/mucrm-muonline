
<div class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4">

        <div>
            <?= view('_components.web.title', ['title' => 'Downloads']) ?>

            <p class="mt-2 text-xs text-[#969398]">
                Escolha uma opção para baixar o cliente do servidor.
            </p>
        </div>

        <span class="rounded-md border border-[#655039] bg-[#2A241E] px-3 py-1.5 text-xs font-semibold text-[#D7B083]">
            MU Online
        </span>

    </div>

    <div class="space-y-7 p-4 sm:p-5">

        <section>

            <div class="mb-4 flex items-center justify-between gap-3">

                <h3 class="text-xs font-bold uppercase tracking-wider text-[#D5B18A]">
                    Cliente do jogo
                </h3>

                <span class="text-xs text-[#848186]">
                    Arquivos disponíveis
                </span>

            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                <?php if (count($downloads ?? []) > 0): ?>

                    <?php foreach ($downloads as $download): ?>

                        <div class="group flex min-w-0 flex-col justify-between rounded-lg border border-white/10 bg-[#1C1D21] p-4 transition-colors hover:border-[#9F7950] hover:bg-[#222327]">

                            <div class="min-w-0">

                                <div class="mb-3 flex items-center justify-between gap-2">

                                    <span class="text-xs font-semibold uppercase tracking-wide text-[#C6A078]">
                                        Download
                                    </span>

                                    <span class="shrink-0 rounded border border-white/10 bg-[#28292D] px-2 py-1 text-xs font-medium text-[#B5B1B0]">
                                        <?= e($download->size) ?> MB
                                    </span>

                                </div>

                                <h2 class="truncate text-sm font-bold text-[#F2EEEA]"
                                    title="<?= e($download->name) ?>">
                                    <?= e($download->name) ?>
                                </h2>

                                <p class="mt-2 line-clamp-3 min-h-12 text-xs leading-5 text-[#A09B9E]">
                                    <?= e($download->description) ?>
                                </p>

                            </div>

                            <div class="mt-5 border-t border-white/10 pt-4">

                                <a href="<?= e($download->url) ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="flex min-h-10 w-full items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-4 py-2.5 text-xs font-bold uppercase tracking-wide text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D]">

                                    Baixar agora

                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-span-full rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-10 text-center">

                        <p class="text-sm font-semibold text-[#CCC6C0]">
                            Nenhum download disponível
                        </p>

                        <p class="mt-2 text-xs text-[#969196]">
                            Os arquivos do servidor aparecerão aqui quando estiverem disponíveis.
                        </p>

                    </div>

                <?php endif; ?>

            </div>

        </section>

        <section class="border-t border-white/10 pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Requisitos de Sistema']) ?>

                <p class="text-xs leading-5 text-[#969398]">
                    Confira as configurações mínimas e recomendadas para executar o jogo.
                </p>

            </div>

            <div class="overflow-x-auto rounded-lg border border-white/10 bg-[#1C1D21]">

                <table class="w-full min-w-[440px] text-left">

                    <thead class="border-b border-white/10 bg-[#25262A]">

                        <tr>

                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-[#C9A77D]">
                                Componente
                            </th>

                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-[#AAA6A7]">
                                Mínimo
                            </th>

                            <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-[#AAA6A7]">
                                Recomendado
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-white/10 text-xs">

                        <tr class="transition-colors hover:bg-white/[0.03]">

                            <td class="px-4 py-3 font-bold text-[#E5DCD3]">
                                Processador
                            </td>

                            <td class="px-4 py-3 text-[#A7A3A6]">
                                Intel Celeron 1.4 GHz
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#EDE8E2]">
                                Intel i3 2.0 GHz+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-white/[0.03]">

                            <td class="px-4 py-3 font-bold text-[#E5DCD3]">
                                Memória RAM
                            </td>

                            <td class="px-4 py-3 text-[#A7A3A6]">
                                2 GB
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#EDE8E2]">
                                4 GB+
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-white/[0.03]">

                            <td class="px-4 py-3 font-bold text-[#E5DCD3]">
                                Sistema
                            </td>

                            <td class="px-4 py-3 text-[#A7A3A6]">
                                Windows 7
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#EDE8E2]">
                                Windows 10 / 11
                            </td>

                        </tr>

                        <tr class="transition-colors hover:bg-white/[0.03]">

                            <td class="px-4 py-3 font-bold text-[#E5DCD3]">
                                Placa de vídeo
                            </td>

                            <td class="px-4 py-3 text-[#A7A3A6]">
                                1 GB VRAM
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#EDE8E2]">
                                4 GB+ VRAM
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

        <section class="border-t border-white/10 pt-6">

            <div class="mb-4">

                <?= view('_components.web.sub_title', ['title' => 'Drivers de Vídeo']) ?>

                <p class="text-xs leading-5 text-[#969398]">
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

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-5">

                <?php foreach ($drivers as $driver): ?>

                    <div class="group flex min-h-24 flex-col items-center justify-center gap-3 rounded-lg border border-white/10 bg-[#1C1D21] p-3 text-center transition-colors hover:border-[#8B704F] hover:bg-[#242429]">

                        <div class="flex h-9 w-full items-center justify-center">

                            <img src="<?= e(src('images/drivers/' . $driver['image'])) ?>"
                                alt="<?= e($driver['name']) ?>"
                                class="max-h-8 max-w-full object-contain opacity-80 transition-opacity group-hover:opacity-100" />

                        </div>

                        <span class="text-xs font-bold uppercase tracking-wide text-[#B9B4B1] transition-colors group-hover:text-[#E8C294]">
                            <?= e($driver['name']) ?>
                        </span>

                    </div>

                <?php endforeach; ?>

            </div>

        </section>

    </div>

</div>
