<?php
/* modules/package/home.vue — pacotes e VIP. Variável: $packages (paginator). */
require_once base_path('themes/muvoke/_helpers.php');

$types  = ['gold' => 'Moedas', 'vip' => 'Plano VIP', 'combo' => 'Combo'];
$coins  = (array) config('user.coins', []);
$logged = logged();
$search = (string) request('search');
$type   = (string) request('type');
$list   = muvoke_rows($packages ?? []);

$pick = [];
foreach ($list as $item) {
    $pick[$item->id] = [
        'title' => (string) $item->title,
        'price' => (string) $item->price,
        'coin'  => $coins[$item->coin_discount]['name'] ?? 'R$',
        'image' => src('platform/packages/' . $item->image),
        'url'   => (string) to('plugins.packages.buy', ['package' => $item->id]),
    ];
}
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Loja',
    'title'    => 'Pacotes e',
    'gold'     => 'VIP',
    'subtitle' => 'Moedas, planos VIP e combos para turbinar sua conta.',
]) ?>

<section class="card overflow-hidden" x-data="{ items: <?= muvoke_json($pick) ?>, chosen: null }">
    <form method="GET" action="<?= e(to('plugins.packages')) ?>" class="grid gap-3 border-b border-zinc-800 p-4 sm:grid-cols-[1fr_220px_auto]">
        <input name="search" value="<?= e($search) ?>" placeholder="Buscar pacote..." class="input" />
        <select name="type" class="input">
            <option value="">Todos os pacotes</option>
            <?php foreach (['gold' => 'Moedas', 'vip' => 'Planos VIP', 'combo' => 'Combos'] as $value => $label): ?>
                <option value="<?= $value ?>" <?= $type === $value ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-primary">Filtrar</button>
    </form>

    <?php if ($list): ?>
        <div class="grid gap-4 p-4 md:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($list as $item): ?>
                <article class="flex flex-col rounded-2xl border border-zinc-800 bg-black/25 p-5 transition-colors hover:border-blue-500/40">
                    <div class="flex items-start gap-4">
                        <img src="<?= e(src('platform/packages/' . $item->image)) ?>" alt="<?= e($item->title) ?>" class="h-20 w-20 shrink-0 object-contain" />
                        <div class="min-w-0">
                            <span class="<?= in_array($item->type, ['vip', 'combo'], true) ? 'chip-gold' : 'chip' ?>"><?= e($types[$item->type] ?? $item->type) ?></span>
                            <h2 class="mt-2 font-display text-lg font-extrabold leading-tight text-white"><?= e($item->title) ?></h2>
                        </div>
                    </div>

                    <?php if (!empty($item->description)): ?>
                        <p class="mt-3 line-clamp-3 text-sm text-zinc-400"><?= e($item->description) ?></p>
                    <?php endif; ?>

                    <ul class="mt-4 space-y-1.5 rounded-xl border border-zinc-800 bg-black/30 p-3 text-sm">
                        <?php if (in_array($item->type, ['gold', 'combo'], true)): ?>
                            <li class="flex justify-between gap-3">
                                <span class="text-zinc-500">Moedas</span>
                                <span class="font-semibold text-white">+ <?= e(muvoke_money($item->quantity_coin)) ?> <?= e($coins[$item->type_coin]['name'] ?? '') ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if (in_array($item->type, ['vip', 'combo'], true)): ?>
                            <li class="flex justify-between gap-3">
                                <span class="text-zinc-500">VIP</span>
                                <span class="font-semibold text-white">+ <?= e($item->quantity_vip) ?> dias</span>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <div class="mt-auto flex items-center justify-between gap-3 pt-5">
                        <p class="font-display text-2xl font-extrabold text-blue-400"><?= e($item->price) ?> <span class="text-xs font-bold text-zinc-500"><?= e($coins[$item->coin_discount]['name'] ?? 'R$') ?></span></p>
                        <button type="button" class="btn-primary btn-sm"
                            @click="<?= $logged ? "chosen = items[{$item->id}]" : '$store.login.show()' ?>">Comprar</button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="p-4"><p class="empty">Nenhum pacote disponível no momento.</p></div>
    <?php endif; ?>

    <div class="px-4 pb-5"><?= $packages->links() ?></div>

    <?php if ($logged): ?>
        <?= view('_components.web.confirm-modal', [
            'open'    => 'chosen !== null',
            'close'   => 'chosen = null',
            'action'  => 'chosen ? chosen.url : \'\'',
            'title'   => 'Confirmar compra',
            'confirm' => 'Confirmar',
            'body'    => '<template x-if="chosen"><div class="space-y-5">'
                . '<img :src="chosen.image" alt="" class="mx-auto h-20 w-20 object-contain" />'
                . '<p class="text-sm text-zinc-300">Comprar <strong class="text-white" x-text="chosen.title"></strong> por '
                . '<strong class="text-white" x-text="chosen.price + \' \' + chosen.coin"></strong>?</p></div></template>',
        ]) ?>
    <?php endif; ?>
</section>
