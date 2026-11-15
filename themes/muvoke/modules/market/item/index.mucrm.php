<?php
/* modules/market/item/index.vue — mercado de itens. Variáveis: $items (paginator), $coin, $categories. */
require_once base_path('themes/muvoke/_helpers.php');

$list      = muvoke_rows($items ?? []);
$coinName  = is_array($coin ?? null) ? ($coin['name'] ?? 'Moedas') : (string) ($coin ?? 'Moedas');
$logged    = logged();
$search    = (string) request('search');
$section   = (string) request('section');
$order     = (string) request('order') ?: 'price_asc';
$categories = (array) ($categories ?? []);

$pick = [];
foreach ($list as $item) {
    $details = (array) ($item->details ?? []);
    $pick[$item->id] = [
        'name'  => item_display_name($item->proto->name, $details),
        'price' => muvoke_money($item->price),
        'image' => item_image($item->proto->image),
        'url'   => (string) to('plugins.market.item.buy', ['id' => $item->id]),
        'tone'  => match (true) {
            !empty($details['is_fenrir'])    => muvoke_fenrir_tone((string) ($details['fenrir_type'] ?? 'red')),
            !empty($details['is_ancient'])   => 'text-yellow-500',
            !empty($details['is_excellent']) => 'text-sky-400',
            default                          => 'text-zinc-100',
        },
    ];
}
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Mercado',
    'title'    => 'Mercado de',
    'gold'     => 'itens',
    'subtitle' => 'Itens anunciados pelos próprios jogadores. Passe o mouse para ver os detalhes.',
]) ?>

<section class="card overflow-hidden" x-data="{ items: <?= muvoke_json($pick) ?>, chosen: null }">
    <form method="GET" action="<?= e(to('plugins.market.item')) ?>" class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-2 lg:grid-cols-[1fr_220px_200px_auto]">
        <input name="search" value="<?= e($search) ?>" placeholder="Buscar item..." class="input" />
        <select name="section" class="input">
            <option value="">Todas as categorias</option>
            <?php foreach ($categories as $id => $name): ?>
                <option value="<?= e($id) ?>" <?= $section !== '' && $section === (string) $id ? 'selected' : '' ?>><?= e($name) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="order" class="input">
            <option value="price_asc" <?= $order === 'price_asc' ? 'selected' : '' ?>>Menor preço</option>
            <option value="price_desc" <?= $order === 'price_desc' ? 'selected' : '' ?>>Maior preço</option>
        </select>
        <button type="submit" class="btn-primary">Buscar</button>
    </form>

    <?php if ($list): ?>
        <div class="grid grid-cols-2 gap-4 p-4 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5">
            <?php foreach ($list as $item): ?>
                <?php
                $details = (array) ($item->details ?? []);
                $name    = $pick[$item->id]['name'];
                $border  = match (true) {
                    !empty($details['is_fenrir'])    => 'border-orange-900/60',
                    !empty($details['is_ancient'])   => 'border-yellow-900/60',
                    !empty($details['is_excellent']) => 'border-sky-900/60',
                    default                          => 'border-zinc-800',
                };
                $glow = match (true) {
                    !empty($details['is_fenrir'])    => 'bg-orange-500/10',
                    !empty($details['is_ancient'])   => 'bg-yellow-500/10',
                    !empty($details['is_excellent']) => 'bg-sky-500/10',
                    default                          => 'bg-blue-500/5',
                };
                $stack = !empty($details['is_stackable']) && (int) ($details['quantity'] ?? 1) > 1;
                ?>
                <article class="flex flex-col rounded-2xl border bg-black/25 p-4 transition-colors hover:bg-zinc-900/60 <?= e($border) ?>">
                    <div class="relative mx-auto my-2">
                        <div class="absolute inset-0 rounded-full blur-lg <?= e($glow) ?>"></div>
                        <?= view('_components.web.item-tip', [
                            'item'  => $item,
                            'name'  => $name,
                            'image' => $pick[$item->id]['image'],
                            'class' => 'relative h-16 w-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)]',
                        ]) ?>
                        <?php if ($stack): ?>
                            <span class="absolute -right-1 -top-1 rounded border border-zinc-900 bg-blue-400 px-1.5 py-0.5 text-[9px] font-bold text-[#2a0c00]">x<?= e((int) $details['quantity']) ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="mt-2 line-clamp-2 text-center text-sm font-semibold <?= e($pick[$item->id]['tone']) ?>"><?= e($name) ?></p>
                    <p class="mt-1 text-center text-[11px] text-zinc-500"><?= e($categories[$item->proto->section] ?? 'Outro') ?></p>
                    <div class="mt-auto pt-4">
                        <p class="text-center font-display text-base font-extrabold text-white"><?= e(muvoke_money($item->price)) ?> <span class="text-[11px] font-bold text-blue-400"><?= e($coinName) ?></span></p>
                        <button type="button" class="btn-ghost btn-sm mt-2 w-full" @click="<?= $logged ? "chosen = items[{$item->id}]" : '$store.login.show()' ?>">Comprar</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="p-4"><p class="empty">Nenhum item encontrado no mercado.</p></div>
    <?php endif; ?>

    <div class="px-4 pb-5"><?= $items->links() ?></div>

    <?php if ($logged): ?>
        <?= view('_components.web.confirm-modal', [
            'open'    => 'chosen !== null',
            'close'   => 'chosen = null',
            'action'  => 'chosen ? chosen.url : \'\'',
            'title'   => 'Confirmar compra',
            'confirm' => 'Confirmar',
            'body'    => '<template x-if="chosen"><div class="space-y-5">'
                . '<div class="mx-auto flex h-20 w-20 items-center justify-center rounded-2xl border border-zinc-800 bg-black/40 p-2"><img :src="chosen.image" alt="" class="h-full w-full object-contain" /></div>'
                . '<p class="text-sm text-zinc-300">Comprar <strong :class="chosen.tone" x-text="chosen.name"></strong> por '
                . '<strong class="text-white" x-text="chosen.price + \' ' . e($coinName) . '\'"></strong>?</p></div></template>',
        ]) ?>
    <?php endif; ?>
</section>
