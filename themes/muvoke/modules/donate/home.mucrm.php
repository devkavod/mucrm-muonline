<?php
/* modules/donate/home.vue — doações. */
require_once base_path('themes/muvoke/_helpers.php');

$paymentGateways = $paymentGateways ?? \MUCRM\modules\donate\support\donation_gateways::available();
$defaultGateway  = $defaultGateway ?? \MUCRM\modules\donate\support\donation_gateways::default();
$payments = count($paymentGateways) > 0;
$coin     = config('user.coins')[config('user.donation.coin')]['name'] ?? 'créditos';
$mpUrl    = flash('checkout_url');
if ($mpUrl === null) {
    $mpUrl = flash('mp_url', '');
}
$mpUrl    = is_string($mpUrl) ? $mpUrl : '';
$amountError = error('amount');
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Apoie o servidor',
    'title'    => 'Doações e',
    'gold'     => 'VIP',
    'subtitle' => 'Sua contribuição mantém o servidor no ar e libera vantagens na sua conta.',
]) ?>

<section class="grid items-start gap-5 lg:grid-cols-[1fr_1fr]">
    <div class="card overflow-hidden">
        <div class="card-head"><h2 class="card-title">Fazer uma doação</h2></div>
        <div class="p-5 sm:p-6">
            <?php if ($payments): ?>
                <?php if (logged()): ?>
                    <form action="<?= e(to('plugin.donate.store')) ?>" method="POST" class="space-y-4"
                        x-data="{ busy: false, amount: <?= muvoke_json((string) old('amount')) ?>, paymentMethod: <?= muvoke_json((string) $defaultGateway) ?> }" @submit="busy = true"
                        <?php if ($mpUrl !== ''): ?>x-init='window.location.href = <?= json_encode($mpUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>'<?php endif; ?>>
                        <?= csrf() ?>

                        <?php if (count($paymentGateways) > 1): ?>
                            <div class="space-y-2">
                                <p class="text-xs font-semibold uppercase tracking-wide text-zinc-400">Meio de pagamento</p>
                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                    <?php foreach ($paymentGateways as $code => $label): ?>
                                        <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-zinc-800 bg-black/25 px-3 py-2.5 text-sm text-zinc-300">
                                            <input type="radio" name="payment_method" value="<?= e($code) ?>" x-model="paymentMethod" class="accent-blue-500">
                                            <span><?= e($label) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <input type="hidden" name="payment_method" value="<?= e((string) $defaultGateway) ?>">
                        <?php endif; ?>

                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                            <?php foreach ([10, 25, 50, 100] as $value): ?>
                                <button type="button" @click="amount = '<?= $value ?>'" class="rounded-xl border py-3 font-display text-base font-extrabold transition-colors"
                                    :class="Number(amount) === <?= $value ?> ? 'border-blue-400/70 bg-blue-950/60 text-blue-200' : 'border-zinc-800 bg-black/25 text-zinc-300 hover:border-zinc-600'">R$ <?= $value ?></button>
                            <?php endforeach; ?>
                        </div>

                        <?= view('_components.web.field-start', ['label' => 'Valor (R$)', 'name' => 'amount']) ?>
                        <input name="amount" x-model="amount" type="number" min="5" max="10000" step="1" inputmode="decimal" placeholder="0" autocomplete="off" required />
                        <?= view('_components.web.field-end', ['name' => 'amount', 'hint' => 'Valor mínimo de R$ 5,00 e máximo de R$ 10.000,00. Você será levado ao pagamento.']) ?>

                        <p class="text-sm text-zinc-400" x-show="Number(amount) >= 5" x-cloak>
                            Você recebe <strong class="font-display text-lg font-extrabold text-blue-400" x-text="Number(amount).toLocaleString('pt-BR')"></strong> <?= e($coin) ?>
                        </p>

                        <button type="submit" class="btn-primary btn-lg w-full" :disabled="busy">
                            <span x-text="busy ? 'Processando...' : 'Continuar para o pagamento'">Continuar para o pagamento</span>
                        </button>
                    </form>
                <?php else: ?>
                    <div class="empty py-8">
                        <p>Entre na sua conta para fazer uma doação.</p>
                        <button type="button" class="btn-primary btn-sm mt-4" @click="$store.login.show()">Entrar</button>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <p class="empty py-8">As doações estão indisponíveis no momento.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid gap-5">
        <article class="card p-6">
            <h2 class="card-title">Destino da doação</h2>
            <p class="mt-3 text-sm leading-relaxed text-zinc-400">Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.</p>
        </article>
        <article class="card p-6">
            <h2 class="card-title">Vantagens VIP</h2>
            <p class="mt-3 text-sm leading-relaxed text-zinc-400">Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens cosméticos e pacotes de experiência.</p>
        </article>
    </div>
</section>
