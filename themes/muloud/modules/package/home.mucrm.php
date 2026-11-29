
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <h1 class="text-sm font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
            Loja de Pacotes e VIPs
        </h1>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
            Confira os pacotes de moedas, planos VIP e combos disponíveis em
            <span class="font-semibold text-[var(--ml-gold)]">
                <?= e(config('app.server.name')) ?>
            </span>.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <form method="GET"
            class="grid grid-cols-1 gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 sm:grid-cols-2 sm:p-4 lg:grid-cols-[minmax(0,1fr)_180px_auto] lg:items-end">

            <div class="min-w-0">

                <label for="package-search"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                    Buscar pacote
                </label>

                <input
                    type="text"
                    name="search"
                    id="package-search"
                    value="<?= e(request('search')) ?>"
                    placeholder="Nome do pacote"
                    class="h-11 w-full min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm text-[var(--ml-text)] outline-none transition-colors placeholder:text-[#7a756c] hover:border-[var(--ml-wood-edge)] focus:border-[var(--ml-accent)]" />

            </div>

            <div class="min-w-0">

                <label for="package-type"
                    class="mb-2 block text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                    Categoria
                </label>

                <select
                    name="type"
                    id="package-type"
                    class="h-11 w-full min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm text-[var(--ml-text)] outline-none transition-colors focus:border-[var(--ml-accent)]">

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
                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[var(--ml-accent)] px-5 py-3 text-sm font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)] active:bg-[#1e7a2c] sm:col-span-2 lg:col-span-1 lg:w-auto">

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
                        'vip' => 'border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] text-[var(--ml-gold)]',
                        'combo' => 'border-[#2a5234] bg-[var(--ml-wood)] text-[var(--ml-gold)]',
                        default => 'border-[var(--ml-line)] bg-[var(--ml-line)] text-[#d7d2c8]',
                    };

                    $hasCoins = in_array($package->type, ['gold', 'combo'], true);
                    $hasVip = in_array($package->type, ['vip', 'combo'], true);

                    $packageCoinName = config('user.coins.' . $package->type_coin . '.name') ?? 'Unidades';
                    $paymentCoinName = config('user.coins.' . $package->coin_discount . '.name') ?? 'R$';
                    ?>

                    <article x-data="{ expanded: false, isSubmitting: false }"
                        class="group flex min-w-0 flex-col border border-[var(--ml-line)] bg-[var(--ml-panel-2)] transition-colors duration-200 hover:border-[var(--ml-accent)]">

                        <div class="flex min-w-0 items-start gap-3 p-3 sm:p-4">

                            <div class="flex size-20 shrink-0 items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-panel)] p-2 sm:size-24">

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

                                <h2 class="mt-3 w-full break-words text-sm font-bold leading-5 text-[var(--ml-text)] sm:text-base">
                                    <?= e($package->title) ?>
                                </h2>

                                <button type="button"
                                    @click="expanded = !expanded"
                                    :aria-expanded="expanded.toString()"
                                    class="mt-3 cursor-pointer text-left text-xs font-semibold text-[var(--ml-gold)] transition-colors hover:text-[var(--ml-gold)]">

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
                            class="border-t border-[var(--ml-line)] bg-[var(--ml-panel-2)]">

                            <div class="p-4">

                                <h3 class="mb-3 text-xs font-bold uppercase text-[var(--ml-mute)]">
                                    Detalhes do pacote
                                </h3>

                                <p class="whitespace-pre-line break-words text-xs leading-6 text-[#d7d2c8]"><?= e($package->description ?? 'Nenhuma especificação detalhada fornecida para este pacote.') ?></p>

                            </div>

                        </div>

                        <div class="flex-1 px-3 pb-3 sm:px-4 sm:pb-4">

                            <div class="border border-[var(--ml-line)] bg-[var(--ml-surface)]">

                                <div class="border-b border-[var(--ml-line)] bg-[var(--ml-panel)] px-3 py-3">

                                    <h3 class="text-xs font-semibold uppercase tracking-wide text-[var(--ml-mute)]">
                                        Incluso no pacote
                                    </h3>

                                </div>

                                <div class="divide-y divide-[var(--ml-line)]">

                                    <?php if ($hasCoins): ?>

                                        <div class="flex min-w-0 items-center justify-between gap-3 px-3 py-3">

                                            <div class="min-w-0">

                                                <p class="text-xs font-semibold text-[var(--ml-text)]">
                                                    Moedas
                                                </p>

                                                <p class="mt-1 text-xs text-[var(--ml-mute)]">
                                                    Créditos do pacote
                                                </p>

                                            </div>

                                            <div class="min-w-0 text-right">

                                                <p class="text-sm font-bold tabular-nums text-[var(--ml-gold)]">
                                                    +<?= e(number_format((float) $package->quantity_coin, 0, ',', '.')) ?>
                                                </p>

                                                <p class="mt-1 break-words text-xs font-medium text-[var(--ml-mute)]">
                                                    <?= e($packageCoinName) ?>
                                                </p>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                    <?php if ($hasVip): ?>

                                        <div class="flex min-w-0 items-center justify-between gap-3 px-3 py-3">

                                            <div class="min-w-0">

                                                <p class="text-xs font-semibold text-[var(--ml-text)]">
                                                    Plano VIP
                                                </p>

                                                <p class="mt-1 text-xs text-[var(--ml-mute)]">
                                                    Duração do benefício
                                                </p>

                                            </div>

                                            <div class="min-w-0 text-right">

                                                <p class="text-sm font-bold tabular-nums text-[var(--ml-gold)]">
                                                    +<?= e($package->quantity_vip) ?>
                                                </p>

                                                <p class="mt-1 text-xs font-medium text-[var(--ml-mute)]">
                                                    Dias VIP
                                                </p>

                                            </div>

                                        </div>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </div>

                        <div class="mt-auto border-t border-[var(--ml-line)] bg-[var(--ml-panel)] p-3 sm:p-4">

                            <form
                                action="<?= e(to('plugins.packages.buy', ['package' => $package->id])) ?>"
                                method="POST"
                                @submit="isSubmitting = true"
                                class="flex min-w-0 flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                                <?= csrf() ?>

                                <div class="min-w-0">

                                    <p class="text-xs font-semibold uppercase text-[var(--ml-mute)]">
                                        Preço do pacote
                                    </p>

                                    <div class="mt-2 flex min-w-0 flex-wrap items-baseline gap-1.5">

                                        <span class="break-all text-lg font-bold tabular-nums text-[var(--ml-text)]">
                                            <?= e($package->price) ?>
                                        </span>

                                        <span class="break-words text-xs font-semibold uppercase text-[var(--ml-gold)]">
                                            <?= e($paymentCoinName) ?>
                                        </span>

                                    </div>

                                </div>

                                <?php if (auth_check()): ?>

                                    <button type="submit"
                                        :disabled="isSubmitting"
                                        class="inline-flex min-h-11 w-full shrink-0 cursor-pointer items-center justify-center bg-[var(--ml-accent)] px-4 py-3 text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)] active:bg-[#1e7a2c] disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">

                                        <span x-show="!isSubmitting">
                                            Adquirir pacote
                                        </span>

                                        <span x-show="isSubmitting" x-cloak>
                                            Processando...
                                        </span>

                                    </button>

                                <?php else: ?>

                                    <div class="inline-flex min-h-11 w-full shrink-0 items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-4 py-3 text-center text-xs font-semibold text-[var(--ml-mute)] sm:w-auto">

                                        Entre para adquirir

                                    </div>

                                <?php endif; ?>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-12 text-center">

                <h2 class="text-sm font-semibold uppercase text-[var(--ml-text)]">
                    Nenhum pacote encontrado
                </h2>

                <p class="mt-3 text-xs leading-5 text-[var(--ml-mute)]">
                    Não há pacotes disponíveis com os filtros selecionados.
                </p>

            </div>

        <?php endif; ?>

        <?php if (isset($packages) && method_exists($packages, 'links')): ?>

            <div class="min-w-0 border-t border-[var(--ml-line)] pt-5">

                <?= $packages->links() ?>

            </div>

        <?php endif; ?>

    </div>

</section>
