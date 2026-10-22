
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="space-y-5 p-4 sm:p-6">

        <div class="flex flex-col gap-3 border-b border-white/10 pb-5 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-sm font-semibold text-[#F0ECE7]">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#969398]">
                    Selecione uma categoria para consultar as classificações.
                </p>
            </div>

            <span class="w-fit shrink-0 rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold text-[#D6AF80]">
                Classificações
            </span>

        </div>

        <div class="min-w-0">
            <?= view('ranking.links') ?>
        </div>

        <div class="flex items-center gap-3 rounded-md border border-white/10 bg-[#1C1D21] px-4 py-3.5">

            <span class="h-8 w-0.5 shrink-0 rounded-full bg-[#C49B6B]"></span>

            <div class="min-w-0">

                <p class="text-xs font-semibold text-[#E5D0B4]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[#969398]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
