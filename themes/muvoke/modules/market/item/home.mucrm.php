<?php
/* HomeMarket.vue — "Mercado de itens" da home: cartões dos anúncios recentes com tooltip e botão de compra. */
require_once base_path('themes/muvoke/_helpers.php');

$market_data = plug('market::home@items');
$items       = $market_data['items'] ?? null;
$logged      = logged();
$coin_key    = config('app.plugins.market_items.coin');
$coin_name   = config('user.coins')[$coin_key]['name'] ?? 'Moedas';
$sections    = (array) config('webshop.categories_items', []);
?>
<?php if ($items && $items->is_not_empty()): ?>
    <section id="mercado" class="mx-auto max-w-[1400px] scroll-mt-32 px-4 py-14 sm:px-6">
        <?= view('_components.web.section-title', [
            'title'    => 'Mercado de',
            'gold'     => 'itens',
            'subtitle' => 'Itens anunciados pelos próprios jogadores. Passe o mouse para ver os detalhes.',
            'extra'    => '<a href="' . e(to('plugins.market.item')) . '" class="link-more mt-4">Ver mercado completo ›</a>',
        ]) ?>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
            <?php foreach ($items as $item): ?>
                <?php
                $details = (array) ($item->details ?? []);
                $name    = item_display_name($item->proto->name, $details);

                $border = match (true) {
                    !empty($details['is_fenrir'])    => 'border-orange-900/60',
                    !empty($details['is_ancient'])   => 'border-yellow-900/60',
                    !empty($details['is_excellent']) => 'border-sky-800/60',
                    default                          => 'border-zinc-800',
                };

                $tone = match (true) {
                    !empty($details['is_fenrir'])    => muvoke_fenrir_tone((string) ($details['fenrir_type'] ?? 'red')),
                    !empty($details['is_ancient'])   => 'text-yellow-500',
                    !empty($details['is_excellent']) => 'text-sky-400',
                    default                          => 'text-zinc-100',
                };
                ?>
                <article class="flex flex-col rounded-2xl border bg-panel p-4 transition-colors hover:bg-zinc-900/60 <?= e($border) ?>">
                    <div class="flex h-24 items-center justify-center rounded-xl bg-[radial-gradient(circle,rgba(255,120,28,0.10),transparent_70%)]">
                        <?= view('_components.web.item-tip', ['item' => $item, 'name' => $name, 'image' => item_image($item->proto->image)]) ?>
                    </div>

                    <h3 class="mt-4 line-clamp-1 text-sm font-semibold <?= e($tone) ?>"><?= e($name) ?></h3>
                    <p class="mt-1 text-[11px] text-zinc-500"><?= e($sections[$item->proto->section] ?? 'Outro') ?></p>

                    <form action="<?= e(to('plugins.market.item.buy', ['id' => $item->id])) ?>" method="POST" class="mt-4">
                        <?= csrf() ?>
                        <button type="<?= $logged ? 'submit' : 'button' ?>" class="btn-ghost btn-sm w-full"
                            title="<?= $logged ? 'Comprar' : 'Entre na sua conta para comprar' ?>"
                            <?= $logged ? '' : '@click="$store.login.show()"' ?>>
                            <?= e(muvoke_money($item->price)) ?>
                            <span class="text-blue-400"><?= e($coin_name) ?></span>
                        </button>
                    </form>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
