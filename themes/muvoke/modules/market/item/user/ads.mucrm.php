<?php
/* modules/market/item/user/ads.vue — meus anúncios de itens. Variável: $items. */
require_once base_path('themes/muvoke/_helpers.php');

$list     = muvoke_rows($items ?? []);
$coinName = (string) (config('user.coins')[config('app.plugins.market_items.coin')]['name'] ?? '');

$pick = [];
foreach ($list as $item) {
    $pick[$item->id] = [
        'name' => item_display_name($item->proto->name, (array) ($item->details ?? [])),
        'url'  => (string) to('plugins.market.item.delete', ['id' => $item->id]),
    ];
}
?>
<?= view('_components.web.page-start', [
    'title'       => 'Meus anúncios',
    'description' => 'Itens que você colocou à venda.',
    'crumbs'      => [
        ['label' => 'Painel', 'href' => (string) to('user.panel')],
        ['label' => 'Vender item', 'href' => (string) to('plugins.market.item.index')],
    ],
]) ?>
    <div x-data="{ items: <?= muvoke_json($pick) ?>, chosen: null }">
        <?php if ($list): ?>
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($list as $item): ?>
                    <?php
                    $details = (array) ($item->details ?? []);
                    $name    = $pick[$item->id]['name'];
                    $tone    = match (true) {
                        !empty($details['is_fenrir'])    => muvoke_fenrir_tone((string) ($details['fenrir_type'] ?? 'red')),
                        !empty($details['is_ancient'])   => 'text-yellow-500',
                        !empty($details['is_excellent']) => 'text-sky-400',
                        default                          => 'text-zinc-100',
                    };
                    $glow = match (true) {
                        !empty($details['is_fenrir'])    => 'bg-orange-500/10',
                        !empty($details['is_ancient'])   => 'bg-yellow-500/10',
                        !empty($details['is_excellent']) => 'bg-sky-500/10',
                        default                          => 'bg-zinc-100/5',
                    };
                    $stack = !empty($details['is_stackable']) && (int) ($details['quantity'] ?? 1) > 1;
                    ?>
                    <article class="flex flex-col items-center rounded-2xl border bg-black/25 p-5 text-center <?= !empty($details['is_fenrir']) ? 'border-orange-900/60' : 'border-zinc-800' ?>">
                        <div class="relative">
                            <div class="absolute inset-0 rounded-full blur-xl <?= e($glow) ?>"></div>
                            <?= view('_components.web.item-tip', [
                                'item'  => $item,
                                'name'  => $name,
                                'image' => item_image($item->proto->image),
                                'class' => 'relative h-16 w-16 object-contain drop-shadow-lg',
                            ]) ?>
                            <?php if ($stack): ?>
                                <span class="absolute -right-1 -top-1 z-10 rounded border border-zinc-900 bg-blue-400 px-1 py-0.5 text-[9px] font-black text-[#2a0c00]">x<?= e((int) $details['quantity']) ?></span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-3 font-semibold <?= e($tone) ?>"><?= e($name) ?></p>
                        <p class="mt-1 font-display text-lg font-extrabold text-white"><?= e(muvoke_money($item->price)) ?> <span class="text-xs font-bold text-blue-400"><?= e($coinName) ?></span></p>
                        <button type="button" class="btn-danger btn-sm mt-4 w-full" @click="chosen = items[<?= (int) $item->id ?>]">Remover</button>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty">Você não tem itens anunciados.</p>
        <?php endif; ?>

        <?= view('_components.web.confirm-modal', [
            'open'    => 'chosen !== null',
            'close'   => 'chosen = null',
            'action'  => 'chosen ? chosen.url : \'\'',
            'method'  => 'DELETE',
            'title'   => 'Remover anúncio',
            'confirm' => 'Remover',
            'danger'  => true,
            'body'    => '<p class="text-sm text-zinc-300" x-show="chosen">Remover o anúncio de <strong class="text-white" x-text="chosen ? chosen.name : \'\'"></strong>?</p>',
        ]) ?>
    </div>
<?= view('_components.web.page-end') ?>
