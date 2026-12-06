
<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <div class="border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Loja de Pacotes e VIPs']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Confira os pacotes de moedas, planos VIP e combos disponíveis em
            <span class="font-semibold text-[#873BEF]">
                <?= e(config('app.server.name')) ?>
            </span>.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="grid grid-cols-1 gap-3 border border-[#361e4c] bg-[#1a0e25] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-[minmax(0,1fr)_180px_auto] lg:items-end">

            <div class="min-w-0">

                <label for="package-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                    Buscar pacote
                </label>

                <input
                    type="text"
                    name="search"
                    id="package-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Nome do pacote"
                    class="h-11 w-full min-w-0 border border-[#412658] bg-[#12081A] px-3 text-sm text-[#EFE7F7] outline-none transition-colors placeholder:text-[#715787] hover:border-[#4e2676] focus:border-[#873BEF]" />

            </div>

            <div class="min-w-0">

                <label for="package-type"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                    Categoria
                </label>

                <select
                    name="type"
                    id="package-type"
                    class="h-11 w-full min-w-0 border border-[#412658] bg-[#12081A] px-3 text-sm text-[#EFE7F7] outline-none transition-colors focus:border-[#873BEF]">

                    <option value="" <?= request('type') == '' ? 'selected' : '' ?>>
                        Todos os pacotes
                    </option>

                    <option value="gold" <?= request('type') == 'gold' ? 'selected' : '' ?>>
                        Apenas moedas
                    </option>

                    <option value="vip" <?= request('type') == 'vip' ? 'selected' : '' ?>>
                        Apenas planos VIP
                    </option>

                    <option value="combo" <?= request('type') == 'combo' ? 'selected' : '' ?>>
                        Combos especiais
                    </option>

                </select>

            </div>

            <button type="submit"
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#6707E7] px-5 py-3 text-sm font-bold uppercase text-[#17032F] transition-colors hover:bg-[#8637EF] active:bg-[#4D03AB] sm:col-span-2 lg:col-span-1 lg:w-auto">

                Filtrar

            </button>

        </form>

        <?php if (count($packages ?? []) > 0): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 md:grid-cols-2">

                <?php foreach ($packages as $package): ?>

                    <?php
                    $typeLabel = match ($package->type) {
                        'vip' => 'Plano VIP',
                        'combo' => 'Combo especial',
                        default => 'Pacote de moedas',
                    };

                    $typeStyle = match ($package->type) {
                        'vip' => 'border-[#4e2676] bg-[#200B39] text-[#873BEF]',
                        'combo' => 'border-[#6B5A1F] bg-[#2A2410] text-[#F5C542]',
                        default => 'border-[#361e4c] bg-[#291639] text-[#D5C3E6]',
                    };

                    $hasCoins = in_array($package->type, ['gold', 'combo'], true);
                    $hasVip = in_array($package->type, ['vip', 'combo'], true);

                    $packageCoinName = config('user.coins.' . $package->type_coin . '.name') ?? 'Unidades';
                    $paymentCoinName = config('user.coins.' . $package->coin_discount . '.name') ?? 'R$';
                    ?>

                    <article x-data="{ expanded: false, isSubmitting: false }"
                        class="group flex min-w-0 flex-col border border-[#361e4c] bg-[#1a0e25] transition-colors duration-200 hover:border-[#873BEF]">

                        <div class="flex min-w-0 items-start gap-3 p-3 sm:p-4">

                            <div class="flex size-20 shrink-0 items-center justify-center border border-[#361e4c] bg-[#20112D] p-2 sm:size-24">

                                <img
                                    src="<?= e(src('platform/packages/' . $package->image)) ?>"
                                    alt="<?= e($package->title) ?>"
                                    loading="lazy"
                                    class="max-h-full max-w-full object-contain" />

                            </div>

                            <div class="flex min-w-0 flex-1 flex-col items-start">

                                <span class="inline-flex max-w-full items-center border px-2 py-1 text-xs font-semibold uppercase <?= $typeStyle ?>">
                                    <?= e($typeLabel) ?>
                                </span>

                                <h2 class="mt-3 w-full break-words text-sm font-bold leading-5 text-[#EFE7F7] sm:text-base">
                                    <?= e($package->title) ?>
                                </h2>

                                <button type="button"
                                    @click="expanded = !expanded"
                                    :aria-expanded="expanded.toString()"
                                    class="mt-3 cursor-pointer text-left text-xs font-semibold text-[#873BEF] transition-colors hover:text-[#873BEF]">

                                    <span x-show="!expanded">
                                        Ver detalhes
                                    </span>

                                    <span x-show="expanded" x-cloak>
                                        Ocultar detalhes
                                    </span>

                                </button>

                            </div>

                        </div>

                        <div x-show="expanded"
                            x-collapse
                            x-cloak
                            class="border-t border-[#2E1940] bg-[#12081A]">

                            <div class="p-4">

                                <h3 class="mb-3 text-xs font-bold uppercase text-[#9C82B2]">
                                    Detalhes do pacote
                                </h3>

                                <p class="whitespace-pre-line break-words text-xs leading-6 text-[#D5C3E6]"><?= e($package->description ?? 'Nenhuma especificação detalhada fornecida para este pacote.') ?></p>

                            </div>

                        </div>

                        <div class="flex-1 px-3 pb-3 sm:px-4 sm:pb-4">

                            <div class="border border-[#2E1940] bg-[#241432]">

                                <div class="border-b border-[#2E1940] bg-[#20112D] px-3 py-3">

                                    <h3 class="text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">
                                        Incluso no pacote
                                    </h3>

                                </div>

                                <div class="divide-y divide-[#2E1940]">

                                    <?php if ($hasCoins): ?>

                                        <div class="flex min-w-0 items-center justify-between gap-3 px-3 py-3">

                                            <div class="min-w-0">

                                                <p class="text-xs font-semibold text-[#C8B3DC]">
                                                    Moedas
                                                </p>

                                                <p class="mt-1 text-xs text-[#9177A7]">
                                                    Créditos do pacote
                                                </p>

                                            </div>

                                            <div class="min-w-0 text-right">

                                                <p class="text-sm font-bold tabular-nums text-[#873BEF]">
                                                    +<?= e(number_format((float) $package->quantity_coin, 0, ',', '.')) ?>
                                                </p>

                                                <p class="mt-1 break-words text-xs font-medium text-[#9C82B2]">
                                                    <?= e($packageCoinName) ?>
                                                </p>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                    <?php if ($hasVip): ?>

                                        <div class="flex min-w-0 items-center justify-between gap-3 px-3 py-3">

                                            <div class="min-w-0">

                                                <p class="text-xs font-semibold text-[#C8B3DC]">
                                                    Plano VIP
                                                </p>

                                                <p class="mt-1 text-xs text-[#9177A7]">
                                                    Duração do benefício
                                                </p>

                                            </div>

                                            <div class="min-w-0 text-right">

                                                <p class="text-sm font-bold tabular-nums text-[#873BEF]">
                                                    +<?= e($package->quantity_vip) ?>
                                                </p>

                                                <p class="mt-1 text-xs font-medium text-[#9C82B2]">
                                                    Dias VIP
                                                </p>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                        <div class="mt-auto border-t border-[#361e4c] bg-[#20112D] p-3 sm:p-4">

                            <form
                                action="<?= e(to('plugins.packages.buy', ['package' => $package->id])) ?>"
                                method="POST"
                                @submit="isSubmitting = true"
                                class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <?= csrf() ?>

                                <div class="min-w-0">

                                    <p class="text-xs font-semibold uppercase text-[#9C82B2]">
                                        Preço do pacote
                                    </p>

                                    <div class="mt-2 flex min-w-0 flex-wrap items-baseline gap-1.5">

                                        <span class="break-all text-lg font-bold tabular-nums text-[#EFE7F7]">
                                            <?= e($package->price) ?>
                                        </span>

                                        <span class="break-words text-xs font-semibold uppercase text-[#873BEF]">
                                            <?= e($paymentCoinName) ?>
                                        </span>

                                    </div>

                                </div>

                                <?php if (auth_check()): ?>

                                    <button type="submit"
                                        :disabled="isSubmitting"
                                        class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[#6707E7] px-4 py-3 text-xs font-bold uppercase text-[#17032F] transition-colors hover:bg-[#8637EF] active:bg-[#4D03AB] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">

                                        <span x-show="!isSubmitting">
                                            Adquirir pacote
                                        </span>

                                        <span x-show="isSubmitting" x-cloak>
                                            Processando...
                                        </span>

                                    </button>

                                <?php else: ?>

                                    <div class="inline-flex min-h-11 w-full shrink-0 items-center justify-center border border-[#361e4c] bg-[#1a0e25] px-4 py-3 text-center text-xs font-semibold text-[#9C82B2] sm:w-auto">

                                        Entre para adquirir

                                    </div>

                                <?php endif; ?>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[#361e4c] bg-[#1a0e25] px-5 py-12 text-center">

                <h2 class="text-sm font-semibold uppercase text-[#C8B3DC]">
                    Nenhum pacote encontrado
                </h2>

                <p class="mt-3 text-xs leading-5 text-[#9C82B2]">
                    Não há pacotes disponíveis com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($packages) && method_exists($packages, 'links')): ?>

            <div class="min-w-0 border-t border-[#361e4c] pt-5">

                <?= $packages->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
