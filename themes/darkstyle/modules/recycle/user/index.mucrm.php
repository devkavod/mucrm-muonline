
<?php
$vaultRows = max(1, (int) $vaultLines);
$occupiedCells = [];

for ($row = 0; $row < $vaultLines; $row++) {
    for ($column = 0; $column < 8; $column++) {
        if (!isset($vaultItems[$row][$column])) {
            continue;
        }

        $vaultItem = $vaultItems[$row][$column];
        $width = max(1, min(8 - $column, (int) ($vaultItem['x'] ?? 1)));
        $height = max(1, min($vaultRows - $row, (int) ($vaultItem['y'] ?? 1)));

        for ($dy = 0; $dy < $height; $dy++) {
            for ($dx = 0; $dx < $width; $dx++) {
                if ($dx !== 0 || $dy !== 0) {
                    $occupiedCells[$row + $dy][$column + $dx] = true;
                }
            }
        }
    }
}
?>

<section x-data="recycleVault()"
    class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 text-[#D4D4D4] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#1a1a1a] bg-[#101010] px-4 py-3">

        <div class="min-w-0 flex-1">

            <?= view('_components.web.title', ['title' => 'Reciclar Itens']) ?>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Selecione itens do seu baú e troque por recompensas.
            </p>

        </div>

        <a href="<?= e(to('user.panel')) ?>" class="ds-back">&laquo; Voltar ao painel</a>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <?php if ($blocked): ?>

            <div class="mx-auto max-w-md border border-[#444444] bg-[#111111] p-4 sm:p-5">

                <h2 class="text-sm font-bold uppercase text-[#FFFFFF]">
                    Reciclagem indisponível
                </h2>

                <p class="mt-3 text-sm leading-6 text-[#D4D4D4]">
                    Você precisa deslogar sua conta no jogo para reciclar itens.
                </p>

                <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                    Após desconectar seu personagem, retorne a esta página para acessar os itens do baú.
                </p>

            </div>

        <?php else: ?>

            <div class="mx-auto w-full min-w-0 max-w-md space-y-3">

                <div class="grid grid-cols-2 gap-2">

                    <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d] p-3 sm:p-4">

                        <p class="text-xs font-semibold uppercase tracking-wide text-[#9A9A9A]">
                            Itens selecionados
                        </p>

                        <p class="mt-3 text-2xl font-bold tabular-nums text-[#EFEFEF]"
                            x-text="selected.length">
                            0
                        </p>

                    </div>

                    <div class="min-w-0 border border-[#444444] bg-[#111111] p-3 sm:p-4">

                        <p class="text-xs font-semibold uppercase tracking-wide text-[#FFFFFF]">
                            Total a receber
                        </p>

                        <p class="mt-3 break-words text-sm font-bold leading-6 text-[#FFFFFF]"
                            x-text="rewardSummary || '—'">
                            —
                        </p>

                    </div>

                </div>

                <div class="min-w-0 border border-[#1a1a1a] bg-[#0d0d0d]">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#1a1a1a] bg-[#101010] px-4 py-3">

                        <div class="min-w-0 flex-1">

                            <h2 class="text-sm font-semibold uppercase tracking-wide text-[#D4D4D4]">
                                Seu Baú
                            </h2>

                            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                                Clique nos itens disponíveis para selecionar.
                            </p>

                        </div>

                        <span class="shrink-0 text-xs font-bold text-[#FF6600]">
                            8 colunas
                        </span>

                    </div>

                    <form action="<?= e(to('plugins.recycle.process')) ?>"
                        method="POST"
                        @submit="if (selected.length === 0 || isSubmitting) { $event.preventDefault() } else { isSubmitting = true }">

                        <?= csrf() ?>

                        <template x-for="entry in selected" :key="entry.slot">
                            <input type="hidden" name="hexes[]" :value="entry.hex">
                        </template>

                        <div class="p-2 sm:p-4">

                            <div class="grid w-full min-w-0 grid-cols-8 gap-0.5 border border-[#1a1a1a] bg-[#101010] p-1.5 sm:gap-1 sm:p-2"
                                style="grid-template-rows: repeat(<?= e($vaultRows) ?>, minmax(0, 1fr)); aspect-ratio: 8 / <?= e($vaultRows) ?>;">

                                <?php for ($i = 0; $i < $vaultLines; $i++): ?>

                                    <?php for ($j = 0; $j < 8; $j++): ?>

                                        <?php if (isset($vaultItems[$i][$j])): ?>

                                            <?php
                                            $item = $vaultItems[$i][$j];

                                            $canRecycle = !empty($item['recycle_valid']);
                                            $reason = $item['recycle_reason'] ?? 'Item não elegível para reciclagem.';

                                            $isAncient = !empty($item['is_ancient']);
                                            $isExcellent = !empty($item['is_excellent']);
                                            $isStackable = !empty($item['is_stackable']);

                                            $itemQuantity = (int) ($item['quantity'] ?? 1);
                                            $itemWidth = max(1, min(8 - $j, (int) ($item['x'] ?? 1)));
                                            $itemHeight = max(1, min($vaultRows - $i, (int) ($item['y'] ?? 1)));

                                            $slotId = $i . ':' . $j;
                                            $slotExpression = "'" . $slotId . "'";

                                            $hexJs = json_encode(
                                                (string) $item['hex'],
                                                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                                            );

                                            $rewardJs = json_encode((float) ($item['recycle_reward'] ?? 0));

                                            $coinJs = json_encode(
                                                (string) ($item['recycle_coin_name'] ?? 'Moedas'),
                                                JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                                            );

                                            $currencyJs = json_encode($item['recycle_currency'] ?? 0);

                                            $itemBorder = $isAncient
                                                ? 'border-yellow-500/40 bg-yellow-950/10'
                                                : ($isExcellent
                                                    ? 'border-stone-500/40 bg-stone-950/10'
                                                    : 'border-[#161616] bg-[#121212]');
                                            ?>

                                            <div class="relative flex min-h-0 min-w-0 items-center justify-center border transition-colors <?= $itemBorder ?> <?= $canRecycle ? 'hover:border-[#444444]' : 'opacity-40' ?>"
                                                style="grid-column: <?= e($j + 1) ?> / span <?= e($itemWidth) ?>; grid-row: <?= e($i + 1) ?> / span <?= e($itemHeight) ?>;"
                                                title="<?= e($canRecycle ? ('Reciclar: +' . number_format((float) $item['recycle_reward'], 0, ',', '.') . ' ' . ($item['recycle_coin_name'] ?? '')) : $reason) ?>"
                                                :class="isSelected(<?= $slotExpression ?>) ? 'border-[#444444] bg-[#1A1A1A] ring-1 ring-inset ring-[#666666]' : ''">

                                                <button type="button"
                                                    <?= $canRecycle ? '' : 'disabled' ?>
                                                    @click="toggleItem(
                                                        <?= $slotExpression ?>,
                                                        <?= e($hexJs) ?>,
                                                        <?= e($rewardJs) ?>,
                                                        <?= e($coinJs) ?>,
                                                        <?= e($currencyJs) ?>
                                                    )"
                                                    :aria-pressed="isSelected(<?= $slotExpression ?>).toString()"
                                                    aria-label="<?= e($canRecycle ? 'Selecionar ' . $item['name'] : 'Item indisponível: ' . $reason) ?>"
                                                    class="relative flex h-full w-full items-center justify-center p-0.5 transition-colors <?= $canRecycle ? 'cursor-pointer hover:bg-[#FF6600]/10' : 'cursor-not-allowed' ?>">

                                                    <img src="<?= e(item_image($item['image'])) ?>"
                                                        alt="<?= e($item['name']) ?>"
                                                        class="max-h-full max-w-full object-contain <?= $canRecycle ? '' : 'grayscale' ?>" />

                                                    <?php if ($isStackable && $itemQuantity > 1): ?>

                                                        <span class="pointer-events-none absolute -bottom-1 -right-1 z-10 border border-[#444444] bg-[#FF6600] px-1 text-xs font-bold tabular-nums text-[#0D0D0D]">
                                                            x<?= e($itemQuantity) ?>
                                                        </span>

                                                    <?php endif; ?>

                                                </button>

                                            </div>

                                        <?php elseif (empty($occupiedCells[$i][$j])): ?>

                                            <div class="min-h-0 min-w-0 border border-[#191919] bg-[#080808] transition-colors hover:border-[#1a1a1a]"
                                                style="grid-column: <?= e($j + 1) ?>; grid-row: <?= e($i + 1) ?>;">
                                            </div>

                                        <?php endif; ?>

                                    <?php endfor; ?>

                                <?php endfor; ?>

                            </div>

                        </div>

                        <div class="border-t border-[#1a1a1a] bg-[#101010] p-3 sm:p-4">

                            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#9A9A9A]">
                                        Selecionados para reciclagem
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-[#FFFFFF]">

                                        <span x-text="selected.length">0</span>

                                        <span x-text="selected.length === 1 ? 'item' : 'itens'">
                                            itens
                                        </span>

                                    </p>

                                </div>

                                <button type="button"
                                    x-show="selected.length > 0"
                                    x-cloak
                                    @click="clearSelection()"
                                    class="inline-flex min-h-9 cursor-pointer items-center justify-center border border-[#1a1a1a] bg-[#0d0d0d] px-3 py-2 text-xs font-semibold text-[#D4D4D4] transition-colors hover:border-[#444444] hover:text-[#EFEFEF]">

                                    Limpar seleção

                                </button>

                            </div>

                            <button type="submit"
                                :disabled="selected.length === 0 || isSubmitting"
                                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#FF6600] px-4 py-3 text-sm font-bold uppercase text-[#0D0D0D] transition-colors hover:bg-[#FF6600] disabled:cursor-not-allowed disabled:border disabled:border-[#1a1a1a] disabled:bg-[#141414] disabled:text-[#8F8F8F]">

                                <span x-show="!isSubmitting">
                                    Reciclar itens selecionados
                                </span>

                                <span x-show="isSubmitting" x-cloak>
                                    Processando...
                                </span>

                            </button>

                        </div>

                    </form>

                </div>

                <div class="border border-[#1a1a1a] bg-[#0d0d0d] p-4">

                    <h3 class="text-sm font-semibold uppercase text-[#FFFFFF]">
                        Informações da reciclagem
                    </h3>

                    <p class="mt-3 text-xs leading-6 text-[#9A9A9A]">
                        Apenas itens que correspondem a uma regra ativa e cumprem os requisitos de level e atributos podem ser selecionados.
                    </p>

                    <p class="mt-2 text-xs leading-6 text-[#9A9A9A]">
                        Confira os itens selecionados e o total de recompensas antes de confirmar a reciclagem.
                    </p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</section>

<script>
    function recycleVault() {
        return {
            selected: [],
            isSubmitting: false,

            get rewardSummary() {
                const totals = new Map();

                for (const item of this.selected) {
                    const key = `${item.currency}:${item.coinName}`;

                    if (!totals.has(key)) {
                        totals.set(key, {
                            amount: 0,
                            coinName: item.coinName
                        });
                    }

                    totals.get(key).amount += item.reward;
                }

                return Array.from(totals.values())
                    .filter(item => item.amount > 0)
                    .map(item => item.amount.toLocaleString('pt-BR') + ' ' + item.coinName)
                    .join(' + ');
            },

            isSelected(slot) {
                return this.selected.some(item => item.slot === slot);
            },

            toggleItem(slot, hex, reward, coinName, currency) {
                if (this.isSubmitting) {
                    return;
                }

                const index = this.selected.findIndex(item => item.slot === slot);

                if (index >= 0) {
                    this.selected.splice(index, 1);
                    return;
                }

                this.selected.push({
                    slot,
                    hex,
                    reward: Number(reward),
                    coinName,
                    currency
                });
            },

            clearSelection() {
                if (this.isSubmitting) {
                    return;
                }

                this.selected = [];
            }
        };
    }
</script>
