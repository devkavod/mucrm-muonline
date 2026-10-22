
<?php
$coinName = config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? 'Moedas';
?>

<section class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <?= view('Market.item.tooltip-loader') ?>

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div>

            <?= view('_components.web.title', ['title' => 'Meus Anúncios']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Gerencie os itens que você colocou à venda no mercado.
            </p>

        </div>

        <a href="<?= e(to('plugins.market.item.index')) ?>"
            class="inline-flex min-h-10 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-white">
            Voltar ao mercado
        </a>

    </div>

    <div class="space-y-4 p-4 sm:p-5">

        <?= view('_components.web.alert-message') ?>

        <?php if (!empty($items) && count($items) > 0): ?>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                <?php foreach ($items as $item): ?>

                    <?php
                    $details = $item->details ?? [];

                    $isExcellent = (bool) ($details['is_excellent'] ?? false);
                    $isAncient = (bool) ($details['is_ancient'] ?? false);
                    $isFenrir = (bool) ($details['is_fenrir'] ?? false);
                    $isStackable = (bool) ($details['is_stackable'] ?? false);

                    $itemQuantity = (int) ($details['quantity'] ?? 1);
                    $displayName = item_display_name($item->proto->name, $details);

                    $nameClass = $isFenrir
                        ? match ((string) ($details['fenrir_type'] ?? 'red')) {
                            'golden' => 'text-yellow-400',
                            'black' => 'text-zinc-300',
                            'blue' => 'text-blue-400',
                            default => 'text-red-400',
                        }
                        : ($isAncient
                            ? 'text-yellow-400'
                            : ($isExcellent ? 'text-blue-400' : 'text-[#F0ECE7]'));

                    $cardBorder = $isFenrir
                        ? 'border-orange-900/50 hover:border-orange-600/60'
                        : ($isAncient
                            ? 'border-yellow-900/50 hover:border-yellow-600/60'
                            : ($isExcellent
                                ? 'border-blue-900/50 hover:border-blue-600/60'
                                : 'border-white/10 hover:border-[#806348]'));

                    $itemBorder = $isFenrir
                        ? 'border-orange-800/40'
                        : ($isAncient
                            ? 'border-yellow-800/40'
                            : ($isExcellent
                                ? 'border-blue-800/40'
                                : 'border-white/10'));

                    $tooltipBorder = $isFenrir
                        ? 'border-orange-600/50'
                        : ($isAncient
                            ? 'border-yellow-600/50'
                            : ($isExcellent
                                ? 'border-blue-600/50'
                                : 'border-[#71583C]'));
                    ?>

                    <article x-data="marketItemTooltip()"
                        class="flex min-w-0 flex-col overflow-hidden rounded-lg border bg-[#1C1D21] transition-colors duration-200 <?= $cardBorder ?>">

                        <div class="flex min-w-0 flex-1 items-start gap-4 p-4">

                            <div class="relative flex size-24 shrink-0 cursor-help items-center justify-center rounded-lg border bg-[#111215] p-2 sm:size-28 <?= $itemBorder ?>"
                                @mouseenter="showItemTooltip()"
                                @mouseleave="showTooltip = false"
                                @mousemove="updatePos($event)">

                                <img src="<?= e(item_image($item->proto->image)) ?>"
                                    alt="<?= e($displayName) ?>"
                                    class="max-h-full max-w-full object-contain" />

                                <?php if ($isStackable && $itemQuantity > 1): ?>

                                    <span class="absolute -right-2 -top-2 flex min-h-6 min-w-6 items-center justify-center rounded-md border border-[#9A784C] bg-[#C49B6B] px-1.5 text-xs font-bold tabular-nums text-[#171411]">
                                        x<?= e($itemQuantity) ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <div class="flex min-w-0 flex-1 flex-col items-start">

                                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-[#C49B6B]">
                                    Item anunciado
                                </p>

                                <h2 class="line-clamp-2 w-full text-sm font-bold leading-5 <?= $nameClass ?>"
                                    title="<?= e($displayName) ?>">
                                    <?= e($displayName) ?>
                                </h2>

                                <span class="mt-2 inline-flex max-w-full items-center rounded-md border border-white/10 bg-[#25262A] px-2 py-1 text-xs font-medium text-[#A8A2A0]">

                                    <span class="truncate">
                                        <?= e(config('webshop.categories_items')[$item->proto->section] ?? 'Outro') ?>
                                    </span>

                                </span>

                                <p class="mt-3 text-xs font-medium text-[#969196]">

                                    <?php if ($isStackable): ?>

                                        Quantidade: <span class="font-bold text-[#D8D2CB]"><?= e($itemQuantity) ?></span>

                                    <?php else: ?>

                                        Level: <span class="font-bold text-[#D8D2CB]">+<?= e($details['level'] ?? 0) ?></span>

                                    <?php endif; ?>

                                </p>

                            </div>

                        </div>

                        <div class="mt-auto border-t border-white/10 bg-[#191A1E] p-4">

                            <div class="mb-4 flex items-center justify-between gap-3">

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#969196]">
                                        Preço anunciado
                                    </p>

                                    <p class="mt-1 text-lg font-bold tabular-nums text-[#E8C294]">
                                        <?= e(number_format((float) $item->price, 0, ',', '.')) ?>
                                    </p>

                                </div>

                                <span class="max-w-32 truncate rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2 text-xs font-semibold text-[#D6AF80]"
                                    title="<?= e($coinName) ?>">

                                    <?= e($coinName) ?>

                                </span>

                            </div>

                            <form action="<?= e(to('plugins.market.item.delete', ['id' => $item->id])) ?>"
                                method="POST">

                                <?= csrf() ?>
                                <?= method('DELETE') ?>

                                <button type="submit"
                                    class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center rounded-md border border-red-500/30 bg-red-500/[0.07] px-4 py-2.5 text-xs font-bold text-red-300 transition-colors hover:border-red-500/50 hover:bg-red-500/15">

                                    Remover anúncio

                                </button>

                            </form>

                        </div>

                    </article>

                    <template x-teleport="body">

                        <div x-data="marketItemTooltip()"
                            x-show="false"
                            class="hidden"></div>

                    </template>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="rounded-lg border border-white/10 bg-[#1C1D21] px-5 py-12 text-center">

                <h3 class="text-sm font-semibold text-[#D5D0CB]">
                    Nenhum anúncio encontrado
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#918D91]">
                    Você não possui itens à venda no mercado neste momento.
                </p>

                <a href="<?= e(to('plugins.market.item.index')) ?>"
                    class="mt-5 inline-flex min-h-10 items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-2.5 text-xs font-bold text-[#171411] transition-colors hover:bg-[#D4AE7D]">

                    Acessar mercado

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>
