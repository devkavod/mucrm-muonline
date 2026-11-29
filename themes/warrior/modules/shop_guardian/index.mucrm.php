
<section class="min-w-0 border border-[#E4DDD2] bg-[#FFFFFF] p-3 text-[#3B332C] sm:p-4">

    <div class="border border-[#E4DDD2] bg-[#FAF7F2] px-4 py-3">

        <?= view('_components.web.title', [
            'title' => 'Novidades exclusivas para você!'
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[#7C7268]">
            Confira os pacotes disponíveis e escolha a melhor opção para seu personagem.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?php foreach (validation_errors() as $error): ?>

            <div class="border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-[#C0392B]">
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
                        class="group flex min-w-0 flex-col border border-[#E0D8CB] bg-[#FFFFFF] transition-colors hover:border-[#B3261E]">

                        <div class="relative flex h-44 items-center justify-center border-b border-[#EAE4DA] bg-[#FAF7F2] p-4 sm:h-48">

                            <img
                                src="<?= e(src("platform/guardian/packages/{$item->imagem}")) ?>"
                                alt="<?= e($item->name) ?>"
                                loading="lazy"
                                class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                            <?php if ($item->limited): ?>

                                <span class="absolute left-3 top-3 border border-[#EBCFC6] bg-[#FBEFE9] px-2.5 py-1 text-xs font-bold uppercase text-[#B3261E]">
                                    Limitado
                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="flex min-w-0 flex-1 flex-col p-3 sm:p-4">

                            <div class="mb-4">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#B3261E]">
                                    Pacote exclusivo
                                </p>

                                <h3
                                    class="min-h-10 break-words text-sm font-bold leading-5 text-[#2A211B]"
                                    title="<?= e($item->name) ?>">

                                    <?= e($item->name) ?>

                                </h3>

                                <?php if (!empty($benefits)): ?>

                                    <details class="group/details mt-3 border border-[#EAE4DA] bg-[#F6F2EC]">

                                        <summary class="cursor-pointer select-none px-3 py-2.5 text-xs font-semibold text-[#3B332C] transition-colors hover:text-[#B3261E] group-open/details:text-[#B3261E]">
                                            Ver benefícios do pacote
                                        </summary>

                                        <div class="space-y-2 border-t border-[#EAE4DA] px-3 py-3">

                                            <?php foreach ($benefits as $benefit): ?>

                                                <p class="break-words text-xs leading-5 text-[#7C7268]">
                                                    <?= e($benefit) ?>
                                                </p>

                                            <?php endforeach; ?>

                                        </div>

                                    </details>

                                <?php endif; ?>

                            </div>

                            <?php if ($item->limited): ?>

                                <div class="mb-4 border border-[#EAE4DA] bg-[#F6F2EC] p-3">

                                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">

                                        <span class="text-xs font-semibold text-[#B3261E]">
                                            Disponibilidade
                                        </span>

                                        <span class="text-xs font-medium tabular-nums text-[#7C7268]">
                                            <?= e($item->sold) ?> / <?= e($item->quantity) ?> vendidos
                                        </span>

                                    </div>

                                    <div
                                        class="h-1.5 w-full overflow-hidden bg-[#FAF7F2]"
                                        role="progressbar"
                                        aria-label="Pacotes vendidos"
                                        aria-valuemin="0"
                                        aria-valuemax="100"
                                        aria-valuenow="<?= e((int) round($progress)) ?>">

                                        <div
                                            class="h-full bg-[#B3261E]"
                                            style="width: <?= e($progress) ?>%">
                                        </div>

                                    </div>

                                </div>

                            <?php endif; ?>

                            <div class="mt-auto space-y-4">

                                <div class="flex min-w-0 flex-wrap items-center justify-between gap-2 border border-[#EAE4DA] bg-[#F6F2EC] px-3 py-3">

                                    <span class="text-xs font-medium text-[#7C7268]">
                                        Preço total
                                    </span>

                                    <div class="inline-flex max-w-full min-w-0 flex-wrap items-baseline justify-end gap-1.5">

                                        <span
                                            class="break-all text-base font-bold tabular-nums text-[#2A211B]"
                                            x-text="(basePrice * Math.max(1, Number(qty) || 1)).toLocaleString('pt-BR', { minimumFractionDigits: 0, maximumFractionDigits: 2 })">
                                            <?= e($item->price) ?>
                                        </span>

                                        <span class="text-xs font-semibold uppercase text-[#B3261E]">
                                            <?= e(config("user.coins.{$item->coin_discount}.name")) ?>
                                        </span>

                                    </div>

                                </div>

                                <div>

                                    <label
                                        for="qty-<?= e($item->id) ?>"
                                        class="mb-2 block text-xs font-semibold text-[#7C7268]">
                                        Quantidade
                                    </label>

                                    <div class="flex h-11 w-36 items-center border border-[#E4DDD2] bg-[#FAF7F2]">

                                        <button
                                            type="button"
                                            aria-label="Diminuir quantidade"
                                            @click="qty = Math.max(1, Math.floor(Number(qty) || 1) - 1)"
                                            class="flex h-full w-10 shrink-0 cursor-pointer items-center justify-center border-r border-[#E4DDD2] text-lg font-medium text-[#3B332C] transition-colors hover:bg-[#FBEFE9] hover:text-[#B3261E]">

                                            −

                                        </button>

                                        <input
                                            id="qty-<?= e($item->id) ?>"
                                            type="number"
                                            min="1"
                                            step="1"
                                            x-model.number="qty"
                                            @change="qty = Math.max(1, Math.floor(Number(qty) || 1))"
                                            class="h-full w-full min-w-0 appearance-none border-0 bg-transparent px-1 text-center text-sm font-bold tabular-nums text-[#2A211B] outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />

                                        <button
                                            type="button"
                                            aria-label="Aumentar quantidade"
                                            @click="qty = Math.max(1, Math.floor(Number(qty) || 1) + 1)"
                                            class="flex h-full w-10 shrink-0 cursor-pointer items-center justify-center border-l border-[#E4DDD2] text-lg font-medium text-[#3B332C] transition-colors hover:bg-[#FBEFE9] hover:text-[#B3261E]">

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
                                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#B3832F] px-4 py-2.5 text-xs font-bold uppercase text-[#2A1A08] transition-colors hover:bg-[#C99A43] disabled:cursor-not-allowed disabled:opacity-60">

                                            <span x-show="!submitting">
                                                Comprar pacote
                                            </span>

                                            <span x-show="submitting" x-cloak>
                                                Processando...
                                            </span>

                                        </button>

                                    </form>

                                <?php else: ?>

                                    <div class="flex min-h-11 w-full items-center justify-center border border-[#E4DDD2] bg-[#FFFFFF] px-3 py-2.5 text-center text-xs font-semibold text-[#7C7268]">

                                        Entre na sua conta para comprar

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <?php if (is_object($items) && method_exists($items, 'links')): ?>

                <div class="min-w-0 border-t border-[#E4DDD2] pt-4">
                    <?= $items->links() ?>
                </div>

            <?php endif; ?>

        <?php else: ?>

            <div class="border border-[#E4DDD2] bg-[#FFFFFF] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-[#2A211B]">
                    Nenhum pacote disponível
                </h3>

                <p class="mx-auto mt-3 max-w-md text-xs leading-6 text-[#7C7268]">
                    Ainda não existem pacotes disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
