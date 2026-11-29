
<section class="min-w-0 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3 text-[#d7d2c8] sm:p-4">

    <div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] px-4 py-3">

        <?= view('_components.web.title', [
            'title' => 'Novidades exclusivas para você!'
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
            Confira os pacotes disponíveis e escolha a melhor opção para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?php foreach (validation_errors() as $error): ?>

            <div class="border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <?= view('_components.web.alert-message') ?>

        <?php if (count($items ?? []) > 0): ?>

            <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

                <?php foreach ($items as $item): ?>

                    <?php
                    $benefits = array_filter(
                        array_map('trim', explode(',', (string) ($item->description ?? ''))),
                        fn($benefit) => $benefit !== ''
                    );

                    $progress = $item->quantity > 0
                        ? max(0, min(100, ($item->sold / $item->quantity) * 100))
                        : 0;
                    ?>

                    <article
                        x-data="{
                            qty: 1,
                            basePrice: <?= e((float) $item->price) ?>,
                            submitting: false
                        }"
                        class="group flex min-w-0 flex-col border border-[var(--ml-line)] bg-[var(--ml-panel-2)] transition-colors hover:border-[var(--ml-accent)]">

                        <div class="relative flex h-44 items-center justify-center border-b border-[var(--ml-line)] bg-[var(--ml-panel)] p-4 sm:h-48">

                            <img
                                src="<?= e(src("platform/guardian/packages/{$item->imagem}")) ?>"
                                alt="<?= e($item->name) ?>"
                                loading="lazy"
                                class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                            <?php if ($item->limited): ?>

                                <span class="absolute left-3 top-3 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-2.5 py-1 text-xs font-bold uppercase text-[var(--ml-gold)]">
                                    Limitado
                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">

                            <div class="mb-4">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[var(--ml-gold)]">
                                    Pacote exclusivo
                                </p>

                                <h3
                                    class="min-h-10 break-words text-sm font-bold leading-5 text-[var(--ml-text)]"
                                    title="<?= e($item->name) ?>">

                                    <?= e($item->name) ?>

                                </h3>

                                <?php if (!empty($benefits)): ?>

                                    <details class="group/details mt-3 border border-[var(--ml-line)] bg-[var(--ml-surface)]">

                                        <summary class="cursor-pointer select-none px-3 py-2.5 text-xs font-semibold text-[#d7d2c8] transition-colors hover:text-[var(--ml-gold)] group-open/details:text-[var(--ml-gold)]">
                                            Ver benefícios do pacote
                                        </summary>

                                        <div class="space-y-2 border-t border-[var(--ml-line)] px-3 py-3">

                                            <?php foreach ($benefits as $benefit): ?>

                                                <p class="break-words text-xs leading-5 text-[var(--ml-mute)]">
                                                    <?= e($benefit) ?>
                                                </p>

                                            <?php endforeach; ?>

                                        </div>

                                    </details>

                                <?php endif; ?>

                            </div>

                            <?php if ($item->limited): ?>

                                <div class="mb-4 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-3">

                                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">

                                        <span class="text-xs font-semibold text-[var(--ml-gold)]">
                                            Disponibilidade
                                        </span>

                                        <span class="text-xs font-medium tabular-nums text-[var(--ml-mute)]">
                                            <?= e($item->sold) ?> / <?= e($item->quantity) ?> vendidos
                                        </span>

                                    </div>

                                    <div
                                        class="h-1.5 w-full overflow-hidden bg-[var(--ml-panel)]"
                                        role="progressbar"
                                        aria-label="Pacotes vendidos"
                                        aria-valuemin="0"
                                        aria-valuemax="100"
                                        aria-valuenow="<?= e((int) round($progress)) ?>">

                                        <div
                                            class="h-full bg-[var(--ml-accent)]"
                                            style="width: <?= e($progress) ?>%">
                                        </div>

                                    </div>

                                </div>

                            <?php endif; ?>

                            <div class="mt-auto space-y-4">

                                <div class="flex min-w-0 flex-wrap items-center justify-between gap-2 border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-3">

                                    <span class="text-xs font-medium text-[var(--ml-mute)]">
                                        Preço total
                                    </span>

                                    <div class="inline-flex max-w-full min-w-0 flex-wrap items-baseline justify-end gap-1.5">

                                        <span
                                            class="break-all text-base font-bold tabular-nums text-[var(--ml-text)]"
                                            x-text="(basePrice * Math.max(1, Number(qty) || 1)).toLocaleString('pt-BR', { minimumFractionDigits: 0, maximumFractionDigits: 2 })">
                                            <?= e($item->price) ?>
                                        </span>

                                        <span class="text-xs font-semibold uppercase text-[var(--ml-gold)]">
                                            <?= e(config("user.coins.{$item->coin_discount}.name")) ?>
                                        </span>

                                    </div>

                                </div>

                                <div>

                                    <label
                                        for="qty-<?= e($item->id) ?>"
                                        class="mb-2 block text-xs font-semibold text-[var(--ml-mute)]">
                                        Quantidade
                                    </label>

                                    <div class="flex h-11 w-36 items-center border border-[var(--ml-line)] bg-[var(--ml-panel)]">

                                        <button
                                            type="button"
                                            aria-label="Diminuir quantidade"
                                            @click="qty = Math.max(1, Math.floor(Number(qty) || 1) - 1)"
                                            class="flex h-full w-10 shrink-0 cursor-pointer items-center justify-center border-r border-[var(--ml-line)] text-lg font-medium text-[#d7d2c8] transition-colors hover:bg-[var(--ml-wood)] hover:text-[var(--ml-gold)]">

                                            −

                                        </button>

                                        <input
                                            id="qty-<?= e($item->id) ?>"
                                            type="number"
                                            min="1"
                                            step="1"
                                            x-model.number="qty"
                                            @change="qty = Math.max(1, Math.floor(Number(qty) || 1))"
                                            class="h-full w-full min-w-0 appearance-none border-0 bg-transparent px-1 text-center text-sm font-bold tabular-nums text-[var(--ml-text)] outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />

                                        <button
                                            type="button"
                                            aria-label="Aumentar quantidade"
                                            @click="qty = Math.max(1, Math.floor(Number(qty) || 1) + 1)"
                                            class="flex h-full w-10 shrink-0 cursor-pointer items-center justify-center border-l border-[var(--ml-line)] text-lg font-medium text-[#d7d2c8] transition-colors hover:bg-[var(--ml-wood)] hover:text-[var(--ml-gold)]">

                                            +

                                        </button>

                                    </div>

                                </div>

                                <?php if (auth_check()): ?>

                                    <form
                                        action="<?= e(to('guardian.packages.buy', [
                                            'item' => $item->id
                                        ])) ?>"
                                        method="POST"
                                        @submit="
                                            qty = Math.max(1, Math.floor(Number(qty) || 1));
                                            submitting = true
                                        "
                                        class="m-0">

                                        <?= csrf() ?>

                                        <input
                                            type="hidden"
                                            name="qty"
                                            :value="Math.max(1, Math.floor(Number(qty) || 1))" />

                                        <button
                                            type="submit"
                                            :disabled="submitting"
                                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[var(--ml-accent)] px-4 py-2.5 text-xs font-bold uppercase text-[var(--ml-on-accent)] transition-colors hover:bg-[var(--ml-accent-deep)] disabled:cursor-not-allowed disabled:opacity-60">

                                            <span x-show="!submitting">
                                                Comprar pacote
                                            </span>

                                            <span x-show="submitting" x-cloak>
                                                Processando...
                                            </span>

                                        </button>

                                    </form>

                                <?php else: ?>

                                    <div class="flex min-h-11 w-full items-center justify-center border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 py-2.5 text-center text-xs font-semibold text-[var(--ml-mute)]">

                                        Entre na sua conta para comprar

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <?php if (is_object($items) && method_exists($items, 'links')): ?>

                <div class="min-w-0 border-t border-[var(--ml-line)] pt-4">
                    <?= $items->links() ?>
                </div>

            <?php endif; ?>

        <?php else: ?>

            <div class="border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-[var(--ml-text)]">
                    Nenhum pacote disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[var(--ml-mute)]">
                    Ainda não existem pacotes disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
