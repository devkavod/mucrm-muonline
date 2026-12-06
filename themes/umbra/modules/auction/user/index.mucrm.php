<section class="min-w-0 border border-[#361e4c] bg-[#1a0e25] p-3 text-[#D5C3E6] sm:p-4">

    <div class="border border-[#361e4c] bg-[#20112D] px-4 py-3">

        <?= view('_components.web.title', ['title' => 'Leilões']) ?>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Dê seus lances nos itens em leilão de
            <span class="font-semibold text-[#873BEF]"><?= e(config('app.server.name')) ?></span>.
        </p>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <?php if ($auctions->count() === 0): ?>

            <div class="border border-[#361e4c] bg-[#20112D] px-5 py-10 text-center">
                <h3 class="text-sm font-bold text-[#F3EAFE]">Nenhum leilão ativo no momento</h3>
                <p class="mt-2 text-xs leading-5 text-[#9C82B2]">Volte mais tarde para conferir os próximos leilões.</p>
            </div>

        <?php endif; ?>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">

            <?php foreach ($auctions as $row): ?>

                <?php $coinName = config('user.coins')[(int) $row->coin]['name'] ?? 'Moedas'; ?>

                <a href="<?= e(to('plugins.auction.show', ['auction' => $row->id])) ?>"
                    class="group flex min-w-0 flex-col overflow-hidden border border-[#361e4c] bg-[#20112D] transition-colors hover:border-[#873BEF]">

                    <?php if ($row->image_url()): ?>
                        <img src="<?= e($row->image_url()) ?>" alt="" class="h-40 w-full object-cover">
                    <?php else: ?>
                        <div class="flex h-40 items-center justify-center bg-[#160b20] text-[#5b3d78]">
                            <i data-lucide="gavel" class="h-10 w-10"></i>
                        </div>
                    <?php endif; ?>

                    <div class="flex-1 space-y-2 p-4">
                        <h3 class="text-sm font-bold text-[#F3EAFE] group-hover:text-white"><?= e($row->name) ?></h3>
                        <p class="text-xs text-[#9C82B2]">Lance mín.: <span class="font-semibold text-[#873BEF]"><?= e(number_format((int) $row->min_bid, 0, ',', '.')) ?> <?= e($coinName) ?></span></p>
                        <p class="text-xs text-[#9C82B2]">Encerra: <span class="text-[#D5C3E6]"><?= e(format_date($row->ends_at, 'd/m/Y H:i')) ?></span></p>
                    </div>

                </a>

            <?php endforeach; ?>

        </div>

        <div class="pt-2"><?= $auctions->links() ?? '' ?></div>

    </div>

</section>
