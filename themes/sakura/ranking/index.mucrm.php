
<section class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3 text-[#313636] sm:p-4">

    <div class="border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#D7DEDF] bg-[#F4F8F8] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#202525]">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#6E7576]">
                    Selecione uma categoria para consultar as classificações.
                </p>

            </div>

            <span class="shrink-0 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2 text-xs font-semibold text-[#34989D]">
                Classificações
            </span>

        </div>

        <div class="min-w-0 border border-[#D7DEDF] bg-[#FFFFFF] p-3">

            <?= view('ranking.links') ?>

        </div>

        <div class="flex min-w-0 items-start gap-3 border border-[#D7DEDF] bg-[#FFFFFF] px-4 py-3">

            <span class="w-0.5 shrink-0 self-stretch bg-[#34989D]"></span>

            <div class="min-w-0">

                <p class="text-xs font-bold text-[#34989D]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[#6E7576]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
