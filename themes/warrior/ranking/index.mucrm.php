
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#7C7268]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#2A211B]">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#7C7268]">
                    Selecione uma categoria para consultar as classificações.
                </p>

            </div>

            <span class="shrink-0 border border-[#EBCFC6] bg-[#FBEFE9] px-3 py-2 text-xs font-semibold text-[#B3261E]">
                Classificações
            </span>

        </div>

        <div class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3">

            <?= view('ranking.links') ?>

        </div>

        <div class="flex min-w-0 items-start gap-3 border border-[#E4DDD2] bg-[#FFFFFF] px-4 py-3">

            <span class="w-0.5 shrink-0 self-stretch bg-[#B3261E]"></span>

            <div class="min-w-0">

                <p class="text-xs font-bold text-[#B3261E]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[#7C7268]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
