<?php
/* modules/shop/items.vue — itens de uma subcategoria. Variáveis: $category, $subCategory, $items (paginator), $coin. */
require_once base_path('themes/muvoke/_helpers.php');

$list     = muvoke_rows($items ?? []);
$subs     = muvoke_rows($category->sub_categories ?? []);
$logged   = logged();
$coinName = $coin['name'] ?? '';
$search   = (string) request('search');
$order    = (string) request('order');
?>
<div class="grid items-start gap-5 lg:grid-cols-[260px_1fr]">
    <?= view('_components.web.shop-nav', ['category' => $category, 'subs' => $subs, 'current' => $subCategory->slug, 'target' => 'shoppings.category.subcategory']) ?>

    <section class="card min-w-0 overflow-hidden">
        <div class="card-head">
            <h1 class="font-display text-lg font-extrabold uppercase text-white"><?= e($subCategory->name) ?></h1>
            <span class="chip"><?= e($category->name) ?></span>
        </div>

        <form method="GET" action="<?= e(to('shoppings.category.subcategory', ['category' => $category->slug, 'subcategory' => $subCategory->slug])) ?>" class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_200px_auto]">
            <input name="search" value="<?= e($search) ?>" placeholder="Buscar item..." class="input" />
            <select name="order" class="input">
                <option value="">Ordenar</option>
                <option value="price_asc" <?= $order === 'price_asc' ? 'selected' : '' ?>>Menor preço</option>
                <option value="price_desc" <?= $order === 'price_desc' ? 'selected' : '' ?>>Maior preço</option>
            </select>
            <button type="submit" class="btn-primary">Buscar</button>
        </form>

        <?php if ($list): ?>
            <div class="grid grid-cols-2 gap-4 p-4 sm:grid-cols-3 xl:grid-cols-4">
                <?php foreach ($list as $item): ?>
                    <article class="flex flex-col rounded-2xl border border-zinc-800 bg-black/25 p-4 transition-colors hover:border-blue-500/40">
                        <div class="flex aspect-[4/3] items-center justify-center rounded-xl bg-[radial-gradient(circle,rgba(255,138,28,0.10),transparent_70%)]">
                            <img src="<?= e(item_image($item->proto->image)) ?>" alt="<?= e($item->proto->name) ?>" class="h-16 w-16 object-contain drop-shadow-[0_4px_8px_rgba(0,0,0,0.7)]" />
                        </div>
                        <p class="mt-3 line-clamp-2 text-center text-sm font-semibold text-zinc-100"><?= e($item->proto->name) ?></p>
                        <div class="mt-auto pt-4">
                            <p class="text-center font-display text-base font-extrabold text-white"><?= e(muvoke_money($item->price)) ?> <span class="text-[11px] font-bold text-blue-400"><?= e($coinName) ?></span></p>
                            <?php if ($logged): ?>
                                <a href="<?= e(to('shoppings.category.subcategory.show_item', ['category' => $category->slug, 'subcategory' => $subCategory->slug, 'item' => $item->id])) ?>"
                                    class="btn-primary btn-sm mt-2 w-full">Montar e comprar</a>
                            <?php else: ?>
                                <button type="button" class="btn-ghost btn-sm mt-2 w-full" @click="$store.login.show()">Entrar para comprar</button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-4"><p class="empty">Nenhum item encontrado nesta subcategoria.</p></div>
        <?php endif; ?>

        <div class="px-4 pb-5"><?= $items->links() ?></div>
    </section>
</div>
