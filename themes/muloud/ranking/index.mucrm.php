
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Rankings']) ?>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
            Conheça os melhores jogadores e guilds de <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="mt-3 space-y-3">

        <div class="flex flex-wrap items-center justify-between gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

            <div class="min-w-0">

                <h2 class="text-sm font-bold text-[var(--ml-text)]">
                    Hall da Fama
                </h2>

                <p class="mt-1.5 text-xs leading-5 text-[var(--ml-mute)]">
                    Selecione uma categoria para consultar as classificações.
                </p>

            </div>

            <span class="shrink-0 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-2 text-xs font-semibold text-[var(--ml-gold)]">
                Classificações
            </span>

        </div>

        <div class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3">

            <?= view('ranking.links') ?>

        </div>

        <div class="flex min-w-0 items-start gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-4 py-3">

            <span class="w-0.5 shrink-0 self-stretch bg-[var(--ml-accent)]"></span>

            <div class="min-w-0">

                <p class="text-xs font-bold text-[var(--ml-gold)]">
                    Escolha seu ranking
                </p>

                <p class="mt-1 text-xs leading-5 text-[var(--ml-mute)]">
                    Clique em uma das categorias acima para visualizar os jogadores e guilds classificados.
                </p>

            </div>

        </div>

    </div>

</section>
