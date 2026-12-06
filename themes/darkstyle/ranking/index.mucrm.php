
<section class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#EFEFEF]">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#9A9A9A]">
                    Selecione uma categoria para consultar as classificações.
                </p>

            </div>

            <span class="shrink-0 text-xs font-bold text-[#FF6600]">
                Classificações
            </span>

        </div>

        <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3">

            <?= view('ranking.links') ?>

        </div>

        <div class="flex min-w-0 items-start gap-3 border border-[#1a1a1a] bg-[#0d0d0d] px-4 py-3">

            <span class="w-0.5 shrink-0 self-stretch bg-[#FF6600]"></span>

            <div class="min-w-0">

                <p class="text-xs font-bold text-[#FFFFFF]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[#9A9A9A]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
