
<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <div class="border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#361e4c] bg-[#20112D] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#EFE7F7]">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#9C82B2]">
                    Selecione uma categoria para consultar as classificações.
                </p>

            </div>

            <span class="shrink-0 border border-[#4e2676] bg-[#200B39] px-3 py-2 text-xs font-semibold text-[#873BEF]">
                Classificações
            </span>

        </div>

        <div class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3">

            <?= view('ranking.links') ?>

        </div>

        <div class="flex min-w-0 items-start gap-3 border border-[#361e4c] bg-[#1a0e25] px-4 py-3">

            <span class="w-0.5 shrink-0 self-stretch bg-[#873BEF]"></span>

            <div class="min-w-0">

                <p class="text-xs font-bold text-[#873BEF]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[#9C82B2]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
