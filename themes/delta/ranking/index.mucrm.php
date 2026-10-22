
<section class="min-w-0 border border-[#3C3C39] bg-[#252424] p-3 text-[#C5C6BE] sm:p-4">

    <div class="border border-[#3A3A3A] bg-[#101010] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[#3C3C39] bg-[#101010] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-white">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[#9D9D9D]">
                    Selecione uma categoria para consultar as classificações.
                </p>

            </div>

            <span class="shrink-0 border border-[#244B65] bg-[#092F4A] px-3 py-2 text-xs font-semibold text-[#BAD8ED]">
                Classificações
            </span>

        </div>

        <div class="min-w-0 border border-[#3C3C39] bg-[#171717] p-3">

            <?= view('ranking.links') ?>

        </div>

        <div class="flex min-w-0 items-start gap-3 border border-[#3C3C39] bg-[#171717] px-4 py-3">

            <span class="w-0.5 shrink-0 self-stretch bg-[#0D74BC]"></span>

            <div class="min-w-0">

                <p class="text-xs font-bold text-[#BAD8ED]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[#9D9D9D]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
