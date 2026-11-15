<?php
/* modules/shop/combo_items.vue — combos de uma subcategoria. Variáveis: $category, $subCategory, $items (paginator de pacotes), $coin. */
require_once base_path('themes/muvoke/_helpers.php');

$list     = muvoke_rows($items ?? []);
$subs     = muvoke_rows($category->sub_categories ?? []);
$logged   = logged();
$coinName = $coin['name'] ?? '';
$search   = (string) request('search');
$order    = (string) request('order');

$pick = [];
foreach ($list as $item) {
    $pieces = [];
    foreach ((array) $item->items as $piece) {
        $piece  = (object) $piece;
        $fenrir = \MUCRM\shared\services\vault\data\shop_item_options::fenrir_combo_item($piece->proto, (int) $piece->excellent);
        $pieces[] = [
            'name'      => $fenrir['label'] ?? $piece->proto->name,
            'image'     => item_image($piece->proto->image),
            'quantity'  => (int) ($piece->quantity ?: 1),
            'excellent' => $fenrir ? false : (bool) $piece->excellent,
            'stats'     => $fenrir ? array_merge([$fenrir['skill']], $fenrir['stats']) : [],
        ];
    }

    $pick[$item->id] = [
        'name'      => (string) $item->name,
        'price'     => muvoke_money($item->price),
        'url'       => (string) to('combo.buy.item', ['category' => $category->slug, 'subcategory' => $subCategory->slug, 'item' => $item->id]),
        'level'     => (int) ($item->level ?? 0),
        'luck'      => (bool) ($item->luck ?? false),
        'skill'     => (bool) ($item->skill ?? false),
        'aditional' => (string) ($item->aditional ?? ''),
        'pieces'    => $pieces,
    ];
}
?>
<div class="grid items-start gap-5 lg:grid-cols-[260px_1fr]" x-data="{ items: <?= muvoke_json($pick) ?>, details: null, chosen: null }">
    <?= view('_components.web.shop-nav', ['category' => $category, 'subs' => $subs, 'current' => $subCategory->slug, 'target' => 'shoppings.combo.category.subcategory']) ?>

    <section class="card min-w-0 overflow-hidden">
        <div class="card-head">
            <h1 class="font-display text-lg font-extrabold uppercase text-white"><?= e($subCategory->name) ?></h1>
            <span class="chip"><?= e($category->name) ?></span>
        </div>

        <form method="GET" action="<?= e(to('shoppings.combo.category.subcategory', ['category' => $category->slug, 'subcategory' => $subCategory->slug])) ?>" class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_200px_auto]">
            <input name="search" value="<?= e($search) ?>" placeholder="Buscar combo..." class="input" />
            <select name="order" class="input">
                <option value="">Ordenar</option>
                <option value="price_asc" <?= $order === 'price_asc' ? 'selected' : '' ?>>Menor preço</option>
                <option value="price_desc" <?= $order === 'price_desc' ? 'selected' : '' ?>>Maior preço</option>
            </select>
            <button type="submit" class="btn-primary">Buscar</button>
        </form>

        <?php if ($list): ?>
            <div class="grid gap-4 p-4 sm:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($list as $item): ?>
                    <article class="flex flex-col overflow-hidden rounded-2xl border border-zinc-800 bg-black/25">
                        <div class="relative flex aspect-[4/3] items-center justify-center bg-[radial-gradient(circle,rgba(255,138,28,0.10),transparent_70%)]">
                            <img src="<?= e(src('platform/combo/' . $item->image)) ?>" alt="<?= e($item->name) ?>" class="h-24 w-24 object-contain" />
                            <?php if ((int) $item->ancient_opt > 0): ?><span class="chip-gold absolute left-3 top-3">Ancient</span><?php endif; ?>
                        </div>
                        <div class="flex flex-1 flex-col border-t border-zinc-800 p-4">
                            <p class="font-display text-base font-extrabold text-white"><?= e($item->name) ?></p>
                            <p class="mt-1 font-display text-lg font-extrabold text-blue-400"><?= e(muvoke_money($item->price)) ?> <span class="text-[11px] text-zinc-500"><?= e($coinName) ?></span></p>
                            <div class="mt-auto grid grid-cols-2 gap-2 pt-4">
                                <button type="button" class="btn-soft btn-sm" @click="details = items[<?= (int) $item->id ?>]">Conteúdo</button>
                                <button type="button" class="btn-primary btn-sm" @click="<?= $logged ? 'chosen = items[' . (int) $item->id . ']' : '$store.login.show()' ?>">Comprar</button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-4"><p class="empty">Nenhum combo encontrado nesta subcategoria.</p></div>
        <?php endif; ?>

        <div class="px-4 pb-5"><?= $items->links() ?></div>
    </section>

    <template x-teleport="body">
        <div x-cloak x-show="details" x-transition.opacity.duration.200ms @keydown.escape.window="details = null" @click.self="details = null"
            class="fixed inset-0 z-[1000] flex items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
            <div class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-zinc-800 bg-panel shadow-[0_40px_80px_-20px_rgba(0,0,0,0.95)]" role="dialog" aria-modal="true">
                <div class="flex items-center justify-between gap-4 border-b border-zinc-800 bg-gradient-to-r from-blue-950/60 to-transparent px-6 py-4">
                    <h2 class="font-display text-base font-extrabold uppercase text-white" x-text="details ? details.name : 'Conteúdo do combo'"></h2>
                    <button type="button" aria-label="Fechar" @click="details = null" class="flex h-8 w-8 items-center justify-center rounded-full text-zinc-400 transition-colors hover:bg-zinc-800 hover:text-white">
                        <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
                <template x-if="details">
                    <div class="space-y-4 p-6">
                        <div class="flex flex-wrap gap-1.5">
                            <span class="chip" x-text="'Level +' + (details.level || 0)"></span>
                            <span x-show="details.luck" class="chip">Luck</span>
                            <span x-show="details.skill" class="chip">Skill</span>
                            <span x-show="details.aditional" class="chip" x-text="details.aditional"></span>
                        </div>
                        <ul class="space-y-2">
                            <template x-for="(piece, index) in details.pieces" :key="index">
                                <li class="flex items-center gap-3 rounded-xl border border-zinc-800 bg-black/25 p-2.5">
                                    <img :src="piece.image" alt="" class="h-10 w-10 shrink-0 object-contain" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold" :class="piece.excellent ? 'text-sky-400' : 'text-zinc-100'" x-text="piece.name"></p>
                                        <p class="text-xs text-zinc-500" x-text="'Quantidade ' + piece.quantity + (piece.excellent ? ' · Excellent' : '')"></p>
                                        <template x-for="(stat, statIndex) in piece.stats" :key="statIndex">
                                            <p class="text-[11px] text-blue-300" x-text="stat"></p>
                                        </template>
                                    </div>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>
            </div>
        </div>
    </template>

    <?php if ($logged): ?>
        <?= view('_components.web.confirm-modal', [
            'open'    => 'chosen !== null',
            'close'   => 'chosen = null',
            'action'  => 'chosen ? chosen.url : \'\'',
            'title'   => 'Confirmar compra',
            'confirm' => 'Confirmar',
            'body'    => '<template x-if="chosen"><p class="text-sm text-zinc-300">Comprar <strong class="text-white" x-text="chosen.name"></strong> por '
                . '<strong class="text-white" x-text="chosen.price + \' ' . e($coinName) . '\'"></strong>?</p></template>',
        ]) ?>
    <?php endif; ?>
</div>
