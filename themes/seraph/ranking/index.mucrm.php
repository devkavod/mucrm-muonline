
<section class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="border border-[#263244] bg-[#161D28] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[#E8EEF6]">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#8A97AA]">
                    Selecione uma categoria para consultar as classificações.
                </p>

            </div>

            <span class="shrink-0 border border-[#335069] bg-[#0E2A36] px-3 py-2 text-xs font-semibold text-[#38D3F2]">
                Classificações
            </span>

        </div>

        <div class="min-w-0 border border-[#263244] bg-[#121821] p-3">

            <?= view('ranking.links') ?>

        </div>

        <div class="flex min-w-0 items-start gap-3 border border-[#263244] bg-[#121821] px-4 py-3">

            <span class="w-0.5 shrink-0 self-stretch bg-[#38D3F2]"></span>

            <div class="min-w-0">

                <p class="text-xs font-bold text-[#38D3F2]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[#8A97AA]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
