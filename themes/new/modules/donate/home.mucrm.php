<?php
$paymentGateways = $paymentGateways ?? \MUCRM\modules\donate\support\donation_gateways::available();
$defaultGateway  = $defaultGateway ?? \MUCRM\modules\donate\support\donation_gateways::default();
$coin     = config('user.coins')[config('user.donation.coin')]['name'] ?? 'créditos';
$mpUrl    = flash('checkout_url');
if ($mpUrl === null) {
    $mpUrl = flash('mp_url', '');
}
$mpUrl    = is_string($mpUrl) ? $mpUrl : '';
$benefits = [
    ['icon' => 'shield-check', 'title' => 'Destino da doação', 'text' => 'Sua contribuição é utilizada exclusivamente para a manutenção do servidor, garantindo estabilidade, proteção DDoS e novos conteúdos mensais.'],
    ['icon' => 'gem', 'title' => 'Vantagens VIP', 'text' => 'Ao contribuir, você recebe créditos automaticamente em sua conta, que podem ser trocados por itens cosméticos e pacotes de experiência.'],
];
$card = 'rounded-sm border border-zinc-800/60 bg-card p-5';
?>
<div class="overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Doações']) ?>

    <div class="space-y-6 p-6">
        <?php if (count($paymentGateways) > 0): ?>
            <?php if (logged()): ?>
                <section class="<?= e($card) ?>">
                    <h2 class="mb-4 font-serif text-sm font-bold uppercase tracking-wide text-bronze-100">Escolha o valor</h2>


                    <form
                        action="<?= e(to('plugin.donate.store')) ?>"
                        method="post"
                        x-data="{ isLoading: false, amount: <?= e(json_encode((string) old('amount'))) ?>, paymentMethod: <?= e(json_encode((string) $defaultGateway)) ?> }"
                        <?php if ($mpUrl !== ''): ?>
                            x-init='window.location.href = <?= json_encode($mpUrl, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>'
                        <?php endif; ?>
                        @submit="isLoading = true"
                        class="space-y-4">
                        <?= csrf() ?>

                        <?php if (count($paymentGateways) > 1): ?>
                            <div class="space-y-2">
                                <p class="text-xs font-medium uppercase tracking-wide text-zinc-400">Meio de pagamento</p>
                                <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                                    <?php foreach ($paymentGateways as $code => $label): ?>
                                        <label class="flex cursor-pointer items-center gap-2 rounded-sm border border-zinc-800 bg-zinc-900 px-3 py-2.5 text-sm text-zinc-300">
                                            <input type="radio" name="payment_method" value="<?= e($code) ?>" x-model="paymentMethod" class="accent-brand-500">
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
                                <button type="button" @click="amount = '<?= e($value) ?>'" class="h-12 rounded font-serif text-lg font-bold transition-colors" :class="Number(amount) === <?= e($value) ?> ? 'bg-brand-500 text-white' : 'bg-zinc-800 text-zinc-200 hover:bg-zinc-200 hover:text-zinc-950'">R$ <?= e($value) ?></button>
                            <?php endforeach; ?>
                        </div>

                        <div>
                            <label for="amount" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-zinc-300">Outro valor</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm font-semibold text-bronze-300">R$</span>
                                <input type="number" name="amount" id="amount" x-model="amount" min="5" max="10000" step="1" placeholder="0" autocomplete="off" required class="block h-12 w-full rounded-sm border border-zinc-800 bg-zinc-900 pl-11 pr-4 text-sm text-white outline-none transition-colors placeholder:text-zinc-500 focus:border-brand-500/60" />
                            </div>
                            <?php if ($amountError = error('amount')): ?><span class="mt-1 block text-xs text-red-400"><?= e($amountError) ?></span><?php endif; ?>
                            <p class="mt-1.5 text-xs text-zinc-500">Mínimo de R$ 5,00 e máximo de R$ 10.000,00.</p>
                        </div>

                        <div class="flex flex-col gap-3 border-t border-zinc-800/60 pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-sm text-zinc-400" x-show="Number(amount) >= 5" x-cloak>Você recebe <strong class="font-serif text-lg font-bold text-brand-400" x-text="Number(amount).toLocaleString('pt-BR')"></strong> <?= e($coin) ?></p>
                            <button type="submit" :disabled="isLoading" class="inline-flex h-11 items-center justify-center gap-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 px-6 text-sm font-semibold text-white transition-colors hover:from-brand-500 hover:to-brand-300 disabled:cursor-not-allowed disabled:opacity-60 sm:ml-auto">
                                <span class="inline-flex items-center gap-2" x-show="!isLoading"><i data-lucide="heart" class="h-4 w-4"></i> Confirmar Doação</span>
                                <span class="inline-flex items-center gap-2" x-show="isLoading" x-cloak><i data-lucide="loader-2" class="h-4 w-4 animate-spin"></i> Processando...</span>
                            </button>
                        </div>
                    </form>
                </section>
            <?php else: ?>
                <section class="<?= e($card) ?> flex flex-col items-center gap-4 text-center sm:flex-row sm:text-left">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-bronze-500/40 bg-zinc-900 text-bronze-300"><i data-lucide="lock" class="h-5 w-5"></i></span>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-serif text-lg font-bold text-white">Entre para fazer sua doação</h2>
                        <p class="text-sm text-zinc-400">Você precisa estar logado para doar e receber seus créditos.</p>
                    </div>
                    <button type="button" onclick="var field = document.getElementById('username'); field.scrollIntoView({ behavior: 'smooth', block: 'center' }); field.focus({ preventScroll: true });" class="inline-flex h-11 shrink-0 items-center gap-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 px-6 text-sm font-semibold text-white transition-colors hover:from-brand-500 hover:to-brand-300"><i data-lucide="log-in" class="h-4 w-4"></i> Entrar</button>
                </section>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
            <?php foreach ($benefits as $benefit): ?>
                <section class="<?= e($card) ?>">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-bronze-500/40 bg-zinc-900 text-bronze-300"><i data-lucide="<?= e($benefit['icon']) ?>" class="h-5 w-5"></i></span>
                        <h3 class="font-serif text-base font-bold text-bronze-100"><?= e($benefit['title']) ?></h3>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-zinc-400"><?= e($benefit['text']) ?></p>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
</div>
