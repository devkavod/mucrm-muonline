
<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <?= view('_components.web.title', [
            'title' => 'Novidades exclusivas para você!'
        ]) ?>

        <p class="mt-2 text-xs leading-5 text-[#969398]">
            Confira os pacotes disponíveis e escolha a melhor opção para seu personagem.
        </p>

    </div>

    <div class="space-y-4 p-4 sm:p-5">

        <?php foreach (validation_errors() as $error): ?>

            <div class="rounded-md border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                <?= e($error) ?>
            </div>

        <?php endforeach; ?>

        <?= view('_components.web.alert-message') ?>

        <?php if (count($items ?? []) > 0): ?>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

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
                        class="group flex min-w-0 flex-col overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21] transition-colors hover:border-[#806348]">

                        <div class="relative flex h-48 items-center justify-center border-b border-white/10 bg-[#101114] p-5">

                            <img
                                src="<?= e(src("platform/guardian/packages/{$item->imagem}")) ?>"
                                alt="<?= e($item->name) ?>"
                                class="max-h-full max-w-full object-contain transition-transform duration-200 group-hover:scale-105" />

                            <?php if ($item->limited): ?>

                                <span class="absolute left-3 top-3 rounded-md border border-[#806348] bg-[#29241F] px-2.5 py-1 text-xs font-bold text-[#E8C294]">
                                    Limitado
                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="flex flex-1 flex-col p-4">

                            <div class="mb-4">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#C49B6B]">
                                    Pacote exclusivo
                                </p>

                                <h3
                                    class="min-h-10 break-words text-sm font-bold leading-5 text-[#F0ECE7]"
                                    title="<?= e($item->name) ?>">

                                    <?= e($item->name) ?>

                                </h3>

                                <?php if (!empty($benefits)): ?>

                                    <details class="mt-3 rounded-md border border-white/10 bg-[#25262A]">

                                        <summary class="cursor-pointer select-none px-3 py-2.5 text-xs font-semibold text-[#C9C4BE] transition-colors hover:text-[#E8C294]">
                                            Ver benefícios do pacote
                                        </summary>

                                        <div class="space-y-2 border-t border-white/10 px-3 py-3">

                                            <?php foreach ($benefits as $benefit): ?>

                                                <p class="break-words text-xs leading-5 text-[#AFA9A3]">
                                                    <?= e($benefit) ?>
                                                </p>

                                            <?php endforeach; ?>

                                        </div>

                                    </details>

                                <?php endif; ?>

                            </div>

                            <?php if ($item->limited): ?>

                                <div class="mb-4 rounded-md border border-white/10 bg-[#25262A] p-3">

                                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">

                                        <span class="text-xs font-semibold text-[#E8C294]">
                                            Disponibilidade
                                        </span>

                                        <span class="text-xs font-medium tabular-nums text-[#AAA4A0]">
                                            <?= e($item->sold) ?> / <?= e($item->quantity) ?> vendidos
                                        </span>

                                    </div>

                                    <div
                                        class="h-1.5 w-full overflow-hidden rounded-full bg-[#151619]"
                                        role="progressbar"
                                        aria-label="Pacotes vendidos"
                                        aria-valuemin="0"
                                        aria-valuemax="100"
                                        aria-valuenow="<?= e((int) round($progress)) ?>">

                                        <div
                                            class="h-full rounded-full bg-[#BD9564]"
                                            style="width: <?= e($progress) ?>%">
                                        </div>

                                    </div>

                                </div>

                            <?php endif; ?>

                            <div class="mt-auto space-y-4">

                                <div class="rounded-md border border-white/10 bg-[#25262A] p-4">

                                    <p class="text-center text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                                        Preço total
                                    </p>

                                    <div class="mt-2 text-center">

                                        <span
                                            class="break-words text-2xl font-bold tabular-nums tracking-tight text-[#E8C294]"
                                            x-text="(basePrice * Math.max(1, Number(qty) || 1)).toLocaleString('pt-BR', { minimumFractionDigits: 0, maximumFractionDigits: 2 })">
                                            <?= e($item->price) ?>
                                        </span>

                                        <span class="ml-1 text-xs font-semibold text-[#B9A48A]">
                                            <?= e(config("user.coins.{$item->coin_discount}.name")) ?>
                                        </span>

                                    </div>

                                </div>

                                <div>

                                    <label
                                        for="qty-<?= e($item->id) ?>"
                                        class="mb-2 block text-center text-xs font-semibold text-[#AAA4A0]">
                                        Quantidade
                                    </label>

                                    <div class="mx-auto flex h-11 w-36 items-center overflow-hidden rounded-md border border-white/10 bg-[#25262A]">

                                        <button
                                            type="button"
                                            aria-label="Diminuir quantidade"
                                            @click="qty = Math.max(1, Math.floor(Number(qty) || 1) - 1)"
                                            class="flex h-full w-11 shrink-0 cursor-pointer items-center justify-center border-r border-white/10 text-lg font-medium text-[#C9C4BE] transition-colors hover:bg-[#33291F] hover:text-[#E8C294]">

                                            −

                                        </button>

                                        <input
                                            id="qty-<?= e($item->id) ?>"
                                            type="number"
                                            min="1"
                                            step="1"
                                            x-model.number="qty"
                                            @change="qty = Math.max(1, Math.floor(Number(qty) || 1))"
                                            class="h-full w-full min-w-0 appearance-none border-0 bg-transparent px-1 text-center text-sm font-bold tabular-nums text-[#F0ECE7] outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />

                                        <button
                                            type="button"
                                            aria-label="Aumentar quantidade"
                                            @click="qty = Math.max(1, Math.floor(Number(qty) || 1) + 1)"
                                            class="flex h-full w-11 shrink-0 cursor-pointer items-center justify-center border-l border-white/10 text-lg font-medium text-[#C9C4BE] transition-colors hover:bg-[#33291F] hover:text-[#E8C294]">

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
                                            class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-4 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] disabled:cursor-not-allowed disabled:opacity-60">

                                            <span x-show="!submitting">
                                                Comprar pacote
                                            </span>

                                            <span x-show="submitting" x-cloak>
                                                Processando...
                                            </span>

                                        </button>

                                    </form>

                                <?php else: ?>

                                    <div class="flex min-h-11 w-full items-center justify-center rounded-md border border-white/10 bg-[#292A2F] px-3 py-2.5 text-center text-xs font-semibold text-[#969196]">

                                        Entre na sua conta para comprar

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <?php if (is_object($items) && method_exists($items, 'links')): ?>

                <div class="flex justify-end border-t border-white/10 pt-4">
                    <?= $items->links() ?>
                </div>

            <?php endif; ?>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-bold text-[#F0ECE7]">
                    Nenhum pacote disponível
                </h3>

                <p class="mx-auto mt-2 max-w-md text-xs leading-6 text-[#969398]">
                    Ainda não existem pacotes disponíveis no momento. Volte mais tarde para conferir as novidades.
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
