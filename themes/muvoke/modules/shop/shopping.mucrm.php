<?php
/* modules/shop/shopping.vue — lista de shoppings. Variáveis: $shoppings, $shoppings_combo. */
require_once base_path('themes/muvoke/_helpers.php');

$groups = array_values(array_filter([
    ['title' => 'Shoppings', 'list' => muvoke_rows($shoppings ?? []), 'route' => 'shoppings.category'],
    ['title' => 'Combos', 'list' => muvoke_rows($shoppings_combo ?? []), 'route' => 'shoppings.combo.category'],
], fn($group) => !empty($group['list'])));
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Loja',
    'title'    => 'Nossos',
    'gold'     => 'shoppings',
    'subtitle' => 'Escolha um shopping para ver as categorias e montar seu item.',
]) ?>

<?php foreach ($groups as $group): ?>
    <section class="space-y-4">
        <h2 class="font-display text-lg font-extrabold uppercase text-white"><?= e($group['title']) ?></h2>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($group['list'] as $shop): ?>
                <a href="<?= e(to($group['route'], ['category' => $shop->slug])) ?>"
                    class="card group relative flex flex-col overflow-hidden p-6 transition-all hover:-translate-y-0.5 hover:border-blue-500/50">
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_100%_0%,rgba(255,120,28,0.14),transparent_55%)] opacity-0 transition-opacity group-hover:opacity-100"></div>
                    <h3 class="relative font-display text-xl font-extrabold uppercase text-white"><?= e($shop->name) ?></h3>
                    <?php if (!empty($shop->description)): ?>
                        <p class="relative mt-2 flex-1 text-sm leading-relaxed text-zinc-400"><?= e($shop->description) ?></p>
                    <?php endif; ?>
                    <span class="link-more relative mt-5">Acessar ›</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endforeach; ?>

<?php if (!$groups): ?>
    <p class="empty">Nenhum shopping disponível no momento.</p>
<?php endif; ?>
