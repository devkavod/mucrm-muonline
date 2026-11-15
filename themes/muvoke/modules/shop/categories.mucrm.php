<?php
/* modules/shop/categories.vue — subcategorias de um shopping. Variável: $category. Define $combo = true para a versão combo. */
require_once base_path('themes/muvoke/_helpers.php');

$combo  = $combo ?? false;
$subs   = muvoke_rows($category->sub_categories ?? []);
$target = $combo ? 'shoppings.combo.category.subcategory' : 'shoppings.category.subcategory';
?>
<div class="grid items-start gap-5 lg:grid-cols-[260px_1fr]">
    <?= view('_components.web.shop-nav', ['category' => $category, 'subs' => $subs, 'target' => $target]) ?>

    <section class="card overflow-hidden">
        <div class="card-head">
            <h1 class="font-display text-lg font-extrabold uppercase text-white"><?= e($category->name ?? '') ?></h1>
        </div>
        <?php if ($subs): ?>
            <div class="grid gap-3 p-5 sm:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($subs as $sub): ?>
                    <a href="<?= e(to($target, ['category' => $category->slug, 'subcategory' => $sub->slug])) ?>"
                        class="group rounded-2xl border border-zinc-800 bg-black/25 px-5 py-4 transition-all hover:-translate-y-0.5 hover:border-blue-500/50">
                        <span class="block font-display text-base font-extrabold text-white group-hover:text-blue-300"><?= e($sub->name) ?></span>
                        <span class="link-more mt-2">Ver itens ›</span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-5"><p class="empty">Este shopping ainda não tem subcategorias.</p></div>
        <?php endif; ?>
    </section>
</div>
