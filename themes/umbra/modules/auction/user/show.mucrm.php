<?php
$highestAmount = $highest ? (int) $highest->amount : 0;
$minNext = max((int) $auction->min_bid, $highestAmount + 1);
$coinName = $coin['name'] ?? 'Moedas';
$open = $auction->is_open_for_bids();
?>
<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">
    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#361e4c] bg-[#20112D] px-4 py-3">
        <?= view('_components.web.title', ['title' => $auction->name]) ?>
        <a href="<?= e(to('plugins.auction')) ?>" class="text-xs font-semibold text-[#873BEF] hover:text-white">&laquo; Voltar aos leilões</a>
    </div>

    <div class="mt-4 space-y-4">
        <?= view('_components.web.alert-message') ?>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <div class="space-y-4 lg:col-span-2">
                <?php if ($auction->image_url()): ?>
                    <img src="<?= e($auction->image_url()) ?>" alt="" class="w-full border border-[#361e4c] object-cover">
                <?php endif; ?>

                <div class="border border-[#361e4c] bg-[#20112D] p-4">
                    <h3 class="mb-2 text-sm font-bold uppercase tracking-wide text-[#F3EAFE]">Descrição</h3>
                    <p class="whitespace-pre-wrap text-sm text-[#C9B6DE]"><?= e((string) $auction->description) ?></p>
                </div>

                <div class="border border-[#361e4c] bg-[#20112D] p-4">
                    <h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-[#F3EAFE]">Premiação</h3>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <?php foreach ($auction->items as $item): ?>
                            <div class="flex items-start gap-3 border border-[#361e4c] bg-[#160b20] p-3">
                                <?php if ($item->proto): ?>
                                    <img src="<?= e(item_image($item->proto->image)) ?>" alt="" class="h-12 w-12 object-contain">
                                    <div>
                                        <p class="text-sm font-semibold text-[#F3EAFE]"><?= e($item->proto->name) ?></p>
                                        <p class="text-[11px] text-[#9C82B2]">
                                            +<?= e($item->item_level) ?>
                                            <?= $item->item_luck ? ' · Luck' : '' ?>
                                            <?= $item->item_skill ? ' · Skill' : '' ?>
                                            <?= $item->item_excellent ? ' · Exc ' . e($item->item_excellent) : '' ?>
                                            <?= $item->item_ancient_opt ? ' · Anc ' . e($item->item_ancient_opt) : '' ?>
                                            <?= $item->item_harmony_opt ? ' · Harmony' : '' ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if ($auction->items->count() === 0): ?>
                            <p class="text-sm text-[#9C82B2]">Nenhum item configurado.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="border border-[#361e4c] bg-[#20112D] p-4 space-y-3">
                    <p class="text-xs uppercase tracking-wide text-[#9C82B2]">Lance mínimo</p>
                    <p class="text-xl font-bold text-[#F3EAFE]"><?= e(number_format((int) $auction->min_bid, 0, ',', '.')) ?> <span class="text-sm font-medium text-[#9C82B2]"><?= e($coinName) ?></span></p>
                    <p class="text-xs uppercase tracking-wide text-[#9C82B2]">Maior lance</p>
                    <p class="text-xl font-bold text-[#873BEF]"><?= e(number_format($highestAmount, 0, ',', '.')) ?> <span class="text-sm font-medium text-[#9C82B2]"><?= e($coinName) ?></span></p>
                    <p class="text-xs text-[#9C82B2]">Encerra em: <span class="text-[#D5C3E6]"><?= e(format_date($auction->ends_at, 'd/m/Y H:i')) ?></span></p>
                    <p class="text-xs text-[#9C82B2]">Status: <span class="text-[#D5C3E6]"><?= e($auction->status) ?></span></p>
                    <?php if ($myBid): ?>
                        <p class="text-xs text-[#E9C27A]">Seu lance atual: <?= e(number_format((int) $myBid->amount, 0, ',', '.')) ?> <?= e($coinName) ?></p>
                    <?php endif; ?>
                    <?php if (logged()): ?>
                        <p class="text-xs text-[#9C82B2]">Disponível para lance: <span class="text-[#F3EAFE]"><?= e(number_format((int) $available, 0, ',', '.')) ?> <?= e($coinName) ?></span></p>
                    <?php endif; ?>
                </div>

                <?php if ($open && logged()): ?>
                    <form action="<?= e(to('plugins.auction.bid', ['auction' => $auction->id])) ?>" method="POST"
                        class="border border-[#361e4c] bg-[#20112D] p-4 space-y-3">
                        <?= csrf() ?>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-[#9C82B2]">Seu lance</label>
                        <input type="number" name="amount" min="<?= e($minNext) ?>" value="<?= e(old('amount', (string) $minNext)) ?>"
                            class="w-full border border-[#361e4c] bg-[#120a1a] px-3 py-2.5 text-sm text-white outline-none focus:border-[#873BEF]">
                        <button type="submit" class="w-full bg-[#6707E7] px-4 py-2.5 text-xs font-bold uppercase tracking-wide text-white">
                            Confirmar lance
                        </button>
                        <p class="text-[11px] text-[#9C82B2]">As moedas não são debitadas agora — ficam comprometidas até o fim do leilão.</p>
                    </form>
                <?php elseif (!$open): ?>
                    <div class="border border-[#361e4c] bg-[#20112D] p-4 text-sm text-[#9C82B2]">
                        Este leilão não está aberto para novos lances.
                    </div>
                <?php else: ?>
                    <div class="border border-[#361e4c] bg-[#20112D] p-4 text-sm text-[#9C82B2]">
                        Faça login para participar.
                    </div>
                <?php endif; ?>

                <div class="border border-[#361e4c] bg-[#20112D] p-4">
                    <h3 class="mb-3 text-sm font-bold uppercase tracking-wide text-[#F3EAFE]">Histórico</h3>
                    <div class="max-h-72 space-y-2 overflow-y-auto">
                        <?php foreach ($logs as $log): ?>
                            <div class="flex items-center justify-between gap-2 border-b border-[#361e4c] py-2 text-xs">
                                <span class="text-[#C9B6DE]"><?= e($log->account) ?></span>
                                <span class="font-semibold text-[#F3EAFE]"><?= e(number_format((int) $log->amount, 0, ',', '.')) ?></span>
                            </div>
                        <?php endforeach; ?>
                        <?php if (count($logs) === 0): ?>
                            <p class="text-xs text-[#9C82B2]">Nenhum lance ainda.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
