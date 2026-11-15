<?php
/*
 * Lista de subcategorias de um shopping (ShopNav.vue).
 * Params: category (objeto com ->name, ->slug), subs (lista), current (slug ativo), target (nome da rota da subcategoria).
 */
require_once base_path('themes/muvoke/_helpers.php');

$subs    = muvoke_rows($subs ?? []);
$current = $current ?? '';
?>
<aside class="card overflow-hidden lg:sticky lg:top-24">
    <div class="card-head py-3.5">
        <h2 class="card-title"><?= e($category->name ?? 'Shopping') ?></h2>
    </div>
    <nav class="flex gap-1.5 overflow-x-auto p-2 lg:flex-col lg:gap-1 lg:overflow-visible">
        <?php foreach ($subs as $sub): ?>
            <a href="<?= e(to($target, ['category' => $category->slug, 'subcategory' => $sub->slug])) ?>"
                class="shrink-0 rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors lg:w-full <?= $sub->slug === $current ? 'bg-blue-950/70 text-blue-300 shadow-[inset_2px_0_0_var(--color-blue-400)]' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' ?>">
                <?= e($sub->name) ?>
            </a>
        <?php endforeach; ?>
        <?php if (!$subs): ?>
            <p class="px-3 py-2 text-sm text-zinc-500">Nenhuma subcategoria.</p>
        <?php endif; ?>
    </nav>
    <div class="border-t border-zinc-800 p-3">
        <a href="<?= e(to('shoppings')) ?>" class="btn-soft btn-sm w-full">Todos os shoppings</a>
    </div>
</aside>
