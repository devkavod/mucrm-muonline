<?php
/* modules/market/item/user/index.vue — vender item (baú). Variáveis: $vaultGrid, $vaultItems, $vaultLines, $coin. */
require_once base_path('themes/muvoke/_helpers.php');

$cells    = muvoke_vault_cells($vaultItems ?? []);
$lines    = max(1, (int) ($vaultLines ?? 15));
$coinName = is_array($coin ?? null) ? (string) ($coin['name'] ?? '') : '';

$sellable = [];
foreach ($cells as $cell) {
    $item = $cell['item'];

    if (!empty($item['active_market']) && !empty($item['hex'])) {
        $sellable[$item['hex']] = [
            'name'  => (string) ($item['display_name'] ?? $item['name'] ?? ''),
            'image' => item_image($item['image'] ?? ''),
        ];
    }
}

$actions = '<a href="' . e(to('plugins.market.item.ads')) . '" class="btn-ghost btn-sm">Meus anúncios</a>';
?>
<?= view('_components.web.page-start', [
    'title'       => 'Vender item',
    'description' => 'Clique em um item do baú para definir o preço e anunciar.',
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
    'actions'     => $actions,
]) ?>
    <div class="mx-auto w-full max-w-md" x-data="{ items: <?= muvoke_json($sellable) ?>, hex: '', get chosen() { return this.items[this.hex] || null; } }">
        <div class="grid grid-cols-8 gap-1 rounded-2xl border border-zinc-800 bg-black/40 p-3 shadow-[inset_0_0_30px_rgba(0,0,0,0.6)]"
            style="grid-template-rows: repeat(<?= $lines ?>, minmax(0, auto))">
            <?php for ($i = 0; $i < $lines; $i++): for ($j = 0; $j < 8; $j++): ?>
                <div class="aspect-square rounded-md border border-zinc-800/40 bg-zinc-950/40" style="grid-column: <?= $j + 1 ?>; grid-row: <?= $i + 1 ?>"></div>
            <?php endfor; endfor; ?>

            <?php foreach ($cells as $cell): ?>
                <?php
                $item = $cell['item'];
                $can  = !empty($item['active_market']) && !empty($item['hex']);
                $name = (string) ($item['display_name'] ?? $item['name'] ?? '');
                $details = (array) ($item['details'] ?? []);
                $frame = !empty($item['is_ancient']) || !empty($details['is_ancient']) ? 'border-yellow-900/50 bg-yellow-950/10'
                    : (!empty($item['is_excellent']) || !empty($details['is_excellent']) ? 'border-sky-900/50 bg-sky-950/20' : 'border-zinc-700/80 bg-zinc-950/80');
                ?>
                <div role="button" tabindex="0" <?= $can ? '@click="hex = ' . muvoke_json((string) $item['hex']) . '" @keydown.enter="hex = ' . muvoke_json((string) $item['hex']) . '"' : '' ?>
                    style="grid-column: <?= $cell['col'] + 1 ?> / span <?= $cell['x'] ?>; grid-row: <?= $cell['line'] + 1 ?> / span <?= $cell['y'] ?>;"
                    class="relative z-[1] flex items-center justify-center rounded-md border p-1 transition-colors <?= $frame ?> <?= $can ? 'cursor-pointer hover:border-blue-400/70 hover:bg-zinc-900' : 'cursor-not-allowed' ?>">
                    <?= view('_components.web.item-tip', [
                        'item'  => $item,
                        'name'  => $name,
                        'image' => item_image($item['image'] ?? ''),
                        'class' => 'max-h-full max-w-full object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]' . ($can ? '' : ' opacity-50 grayscale'),
                        'wrap'  => 'relative flex h-full w-full items-center justify-center',
                    ]) ?>
                    <?php if (!empty($item['is_stackable']) && (int) ($item['quantity'] ?? 1) > 1): ?>
                        <span class="absolute -bottom-1 -right-1 z-10 rounded border border-zinc-900 bg-blue-400 px-1 py-0.5 text-[9px] font-black leading-none text-[#2a0c00]">x<?= e($item['quantity']) ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-3 text-center text-xs text-zinc-500">Itens em cinza não podem ser vendidos no mercado.</p>

        <?= view('_components.web.confirm-modal', [
            'open'    => 'hex !== \'\' && chosen !== null',
            'close'   => 'hex = \'\'',
            'action'  => '\'' . e(to('plugins.market.item.store')) . '\'',
            'title'   => 'Vender item',
            'confirm' => 'Colocar à venda',
            'fields'  => '<input type="hidden" name="hex" :value="hex" />',
            'body'    => '<div class="space-y-4 text-left">'
                . '<div class="flex items-center gap-3">'
                . '<div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-zinc-800 bg-black/40 p-1.5"><img :src="chosen ? chosen.image : \'\'" alt="" class="h-full w-full object-contain" /></div>'
                . '<div class="min-w-0"><p class="truncate font-semibold text-white" x-text="chosen ? chosen.name : \'\'"></p>'
                . '<p class="text-xs text-zinc-500">Preço de venda' . ($coinName !== '' ? ' em ' . e($coinName) : '') . '</p></div></div>'
                . '<label class="block space-y-1.5"><span class="label">Preço</span>'
                . '<input name="price" type="number" min="1" step="1" inputmode="numeric" placeholder="0" required class="input" />'
                . (($priceError = error('price')) !== '' ? '<span class="block text-xs text-blood-300">' . e($priceError) . '</span>' : '')
                . '</label></div>',
        ]) ?>
    </div>
<?= view('_components.web.page-end') ?>
