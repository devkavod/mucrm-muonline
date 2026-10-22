
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', ['title' => 'Loja de Pacotes e VIPs']) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Confira os pacotes de moedas, planos VIP e combos disponíveis em <?= e(config('app.server.name')) ?>.
        </p>

    </div>

    <div class="space-y-5 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="grid grid-cols-1 gap-3 rounded-lg border border-white/10 bg-[#1C1D21] p-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_220px_auto] lg:items-end">

            <div class="min-w-0">

                <label for="package-search"
                    class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                    Buscar pacote
                </label>

                <input type="text"
                    name="search"
                    id="package-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Nome do pacote"
                    class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] focus:border-[#C49B6B]" />

            </div>

            <div class="min-w-0">

                <label for="package-type"
                    class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
                    Categoria
                </label>

                <select name="type"
                    id="package-type"
                    class="h-11 w-full rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors focus:border-[#C49B6B]">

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
                class="inline-flex h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-6 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] sm:col-span-2 lg:col-span-1 lg:w-auto">
                Filtrar
            </button>

        </form>

        <?php if (count($packages ?? []) > 0): ?>

            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">

                <?php foreach ($packages as $package): ?>

                    <?php
                    $typeLabel = match ($package->type) {
                        'vip' => 'Plano VIP',
                        'combo' => 'Combo especial',
                        default => 'Pacote de moedas',
                    };

                    $typeStyle = match ($package->type) {
                        'vip' => 'border-violet-500/30 bg-violet-500/10 text-violet-300',
                        'combo' => 'border-blue-500/30 bg-blue-500/10 text-blue-300',
                        default => 'border-[#80613F] bg-[#30281F] text-[#E5BF91]',
                    };

                    $hasCoins = in_array($package->type, ['gold', 'combo'], true);
                    $hasVip = in_array($package->type, ['vip', 'combo'], true);

                    $packageCoinName = config('user.coins.' . $package->type_coin . '.name') ?? 'Unidades';
                    $paymentCoinName = config('user.coins.' . $package->coin_discount . '.name') ?? 'R$';
                    ?>

                    <article x-data="{ expanded: false, isSubmitting: false }"
                        class="flex min-w-0 flex-col overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21] transition-colors hover:border-[#806348]">

                        <div class="flex min-w-0 items-start gap-4 p-4 sm:p-5">

                            <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-[#71583C] bg-[#111215] p-2 sm:size-24">

                                <img src="<?= e(src('platform/packages/' . $package->image)) ?>"
                                    alt="<?= e($package->title) ?>"
                                    class="max-h-full max-w-full object-contain" />

                            </div>

                            <div class="flex min-w-0 flex-1 flex-col items-start">

                                <span class="inline-flex max-w-full items-center rounded-md border px-2.5 py-1 text-xs font-semibold <?= $typeStyle ?>">
                                    <?= e($typeLabel) ?>
                                </span>

                                <h2 class="mt-3 w-full break-words text-base font-bold leading-6 text-[#F0ECE7]">
                                    <?= e($package->title) ?>
                                </h2>

                                <button type="button"
                                    @click="expanded = !expanded"
                                    :aria-expanded="expanded.toString()"
                                    class="mt-2 cursor-pointer text-left text-xs font-semibold text-[#C49B6B] transition-colors hover:text-[#E8C294]">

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
                            class="border-t border-white/10 bg-[#191A1E]">

                            <div class="px-4 py-4 sm:px-5">

                                <h3 class="mb-2 text-xs font-bold text-[#D5B48D]">
                                    Detalhes do pacote
                                </h3>

                                <p class="whitespace-pre-line break-words text-xs leading-6 text-[#AAA4A0]"><?= e($package->description ?? 'Nenhuma especificação detalhada fornecida para este pacote.') ?></p>

                            </div>

                        </div>

                        <div class="flex-1 px-4 pb-4 sm:px-5 sm:pb-5">

                            <div class="rounded-lg border border-white/10 bg-[#25262A]">

                                <div class="border-b border-white/10 px-4 py-3">

                                    <p class="text-xs font-bold uppercase tracking-wide text-[#BFA17E]">
                                        Incluso no pacote
                                    </p>

                                </div>

                                <div class="divide-y divide-white/10">

                                    <?php if ($hasCoins): ?>

                                        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">

                                            <div>

                                                <p class="text-xs font-semibold text-[#B2ACAA]">
                                                    Moedas
                                                </p>

                                                <p class="mt-1 text-xs text-[#838087]">
                                                    Créditos do pacote
                                                </p>

                                            </div>

                                            <div class="text-right">

                                                <p class="text-sm font-bold tabular-nums text-[#E8C294]">
                                                    +<?= e(number_format((float) $package->quantity_coin, 0, ',', '.')) ?>
                                                </p>

                                                <p class="mt-1 text-xs font-medium text-[#B9A48A]">
                                                    <?= e($packageCoinName) ?>
                                                </p>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                    <?php if ($hasVip): ?>

                                        <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">

                                            <div>

                                                <p class="text-xs font-semibold text-[#B2ACAA]">
                                                    Plano VIP
                                                </p>

                                                <p class="mt-1 text-xs text-[#838087]">
                                                    Duração do benefício
                                                </p>

                                            </div>

                                            <div class="text-right">

                                                <p class="text-sm font-bold tabular-nums text-[#E8C294]">
                                                    +<?= e($package->quantity_vip) ?>
                                                </p>

                                                <p class="mt-1 text-xs font-medium text-[#B9A48A]">
                                                    Dias VIP
                                                </p>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                        <div class="mt-auto border-t border-white/10 bg-[#191A1E] p-4 sm:px-5">

                            <form action="<?= e(to('plugins.packages.buy', ['package' => $package->id])) ?>"
                                method="POST"
                                @submit="isSubmitting = true"
                                class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <?= csrf() ?>

                                <div class="min-w-0">

                                    <p class="text-xs font-semibold text-[#969196]">
                                        Preço do pacote
                                    </p>

                                    <div class="mt-2 flex flex-wrap items-baseline gap-2">

                                        <span class="text-xl font-bold tabular-nums tracking-tight text-[#E8C294]">
                                            <?= e($package->price) ?>
                                        </span>

                                        <span class="text-xs font-semibold text-[#B9A48A]">
                                            <?= e($paymentCoinName) ?>
                                        </span>

                                    </div>

                                </div>

                                <?php if (auth_check()): ?>

                                    <button type="submit"
                                        :disabled="isSubmitting"
                                        class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-6 py-2.5 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">

                                        <span x-show="!isSubmitting">
                                            Adquirir pacote
                                        </span>

                                        <span x-show="isSubmitting" x-cloak>
                                            Processando...
                                        </span>

                                    </button>

                                <?php else: ?>

                                    <div class="inline-flex min-h-11 w-full shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#2B2C31] px-4 py-2.5 text-center text-xs font-semibold text-[#969196] sm:w-auto">
                                        Entre para adquirir
                                    </div>

                                <?php endif; ?>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[#D5D0CB]">
                    Nenhum pacote encontrado
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#918D91]">
                    Não há pacotes disponíveis com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($packages) && method_exists($packages, 'links')): ?>

            <div class="flex justify-end border-t border-white/10 pt-5">
                <?= $packages->links() ?>
            </div>

        <?php endif; ?>

    </div>

</section>
