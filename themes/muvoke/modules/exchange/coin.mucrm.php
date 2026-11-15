<?php
/* modules/exchange/coin.vue — troca de moedas. Variáveis: $info, $config_coin_discount, $config_coin_receive. */
require_once base_path('themes/muvoke/_helpers.php');

$remove       = (float) ($info['quantity_remove'] ?? 0);
$receive      = (float) ($info['quantity_receive'] ?? 0);
$discountName = $config_coin_discount['name'] ?? '';
$receiveName  = $config_coin_receive['name'] ?? '';
?>
<?= view('_components.web.page-start', [
    'title'       => 'Troca de moedas',
    'description' => 'Converta seu saldo de uma moeda para outra.',
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
]) ?>
    <div class="grid max-w-3xl items-center gap-3 sm:grid-cols-[1fr_auto_1fr]">
        <div class="rounded-2xl border border-zinc-800 bg-black/30 px-5 py-4 text-center">
            <p class="text-xs text-zinc-500">A cada</p>
            <p class="mt-1 font-display text-2xl font-extrabold text-white"><?= e(muvoke_money($remove)) ?></p>
            <p class="text-sm text-zinc-400"><?= e($discountName) ?></p>
        </div>
        <span class="text-center font-display text-xl font-black text-blue-400">→</span>
        <div class="rounded-2xl border border-blue-500/40 bg-blue-950/50 px-5 py-4 text-center">
            <p class="text-xs text-zinc-400">Você recebe</p>
            <p class="mt-1 font-display text-2xl font-extrabold text-blue-300"><?= e(muvoke_money($receive)) ?></p>
            <p class="text-sm text-zinc-300"><?= e($receiveName) ?></p>
        </div>
    </div>

    <form action="<?= e(to('plugins.coin.trade')) ?>" method="POST" class="max-w-md space-y-4"
        x-data="{ quantity: <?= muvoke_json((string) old('quantity')) ?>, remove: <?= $remove ?>, receive: <?= $receive ?>,
            get n() { const q = Number(this.quantity); return q > 0 && Number.isFinite(q) ? q : 0; },
            fmt(v) { return Number(v).toLocaleString('pt-BR'); } }">
        <?= csrf() ?>

        <?= view('_components.web.field-start', ['label' => 'Quantidade de trocas', 'name' => 'quantity']) ?>
        <input name="quantity" x-model="quantity" inputmode="numeric" placeholder="0" autocomplete="off" />
        <?= view('_components.web.field-end', ['name' => 'quantity', 'hint' => 'Cada troca usa a cotação acima.']) ?>

        <p class="-mt-2 text-xs text-zinc-400" x-show="n" x-cloak>
            Você entrega <strong class="text-zinc-200" x-text="fmt(n * remove)"></strong> <?= e($discountName) ?>
            e recebe <strong class="text-zinc-200" x-text="fmt(n * receive)"></strong> <?= e($receiveName) ?>.
        </p>

        <button type="submit" class="btn-primary">Confirmar troca</button>
    </form>
<?= view('_components.web.page-end') ?>
