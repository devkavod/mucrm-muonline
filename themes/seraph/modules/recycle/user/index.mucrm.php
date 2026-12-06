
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
    class="min-w-0 border border-[#263244] bg-[#121821] p-3 text-[#C9D3E0] sm:p-4">

    <div class="flex flex-wrap items-center justify-between gap-3 border border-[#263244] bg-[#161D28] px-4 py-3">

        <div class="min-w-0 flex-1">

            <?= view('_components.web.title', ['title' => 'Reciclar Itens']) ?>

            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                Selecione itens do seu baú e troque por recompensas.
            </p>

        </div>

        <a href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 shrink-0 items-center justify-center border border-[#263244] bg-[#19212D] px-4 py-2 text-xs font-semibold text-[#C9D3E0] transition-colors hover:border-[#38D3F2] hover:bg-[#1C2533] hover:text-[#E8EEF6]">
            Voltar ao painel
        </a>

    </div>

    <div class="mt-4 space-y-4">

        <?= view('_components.web.alert-message') ?>

        <?php if ($blocked): ?>

            <div class="mx-auto max-w-md border border-[#335069] bg-[#0E2A36] p-4 sm:p-5">

                <h2 class="text-sm font-bold uppercase text-[#38D3F2]">
                    Reciclagem indisponível
                </h2>

                <p class="mt-3 text-sm leading-6 text-[#C9D3E0]">
                    Você precisa deslogar sua conta no jogo para reciclar itens.
                </p>

                <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                    Após desconectar seu personagem, retorne a esta página para acessar os itens do baú.
                </p>

            </div>

        <?php else: ?>

            <div class="mx-auto w-full min-w-0 max-w-md space-y-3">

                <div class="grid grid-cols-2 gap-2">

                    <div class="min-w-0 border border-[#263244] bg-[#121821] p-3 sm:p-4">

                        <p class="text-xs font-semibold uppercase tracking-wide text-[#8A97AA]">
                            Itens selecionados
                        </p>

                        <p class="mt-3 text-2xl font-bold tabular-nums text-[#E8EEF6]"
                            x-text="selected.length">
                            0
                        </p>

                    </div>

                    <div class="min-w-0 border border-[#335069] bg-[#0E2A36] p-3 sm:p-4">

                        <p class="text-xs font-semibold uppercase tracking-wide text-[#38D3F2]">
                            Total a receber
                        </p>

                        <p class="mt-3 break-words text-sm font-bold leading-6 text-[#38D3F2]"
                            x-text="rewardSummary || '—'">
                            —
                        </p>

                    </div>

                </div>

                <div class="min-w-0 border border-[#263244] bg-[#121821]">

                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#263244] bg-[#161D28] px-4 py-3">

                        <div class="min-w-0 flex-1">

                            <h2 class="text-sm font-semibold uppercase tracking-wide text-[#C9D3E0]">
                                Seu Baú
                            </h2>

                            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                                Clique nos itens disponíveis para selecionar.
                            </p>

                        </div>

                        <span class="shrink-0 border border-[#335069] bg-[#0E2A36] px-3 py-1.5 text-xs font-semibold text-[#38D3F2]">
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

                            <div class="grid w-full min-w-0 grid-cols-8 gap-0.5 border border-[#263244] bg-[#161D28] p-1.5 sm:gap-1 sm:p-2"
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
                                                    : 'border-[#202B3A] bg-[#19212D]');
                                            ?>

                                            <div class="relative flex min-h-0 min-w-0 items-center justify-center border transition-colors <?= $itemBorder ?> <?= $canRecycle ? 'hover:border-[#38D3F2]' : 'opacity-40' ?>"
                                                style="grid-column: <?= e($j + 1) ?> / span <?= e($itemWidth) ?>; grid-row: <?= e($i + 1) ?> / span <?= e($itemHeight) ?>;"
                                                title="<?= e($canRecycle ? ('Reciclar: +' . number_format((float) $item['recycle_reward'], 0, ',', '.') . ' ' . ($item['recycle_coin_name'] ?? '')) : $reason) ?>"
                                                :class="isSelected(<?= $slotExpression ?>) ? 'border-[#38D3F2] bg-[#123A55] ring-1 ring-inset ring-[#38D3F2]' : ''">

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
                                                    class="relative flex h-full w-full items-center justify-center p-0.5 transition-colors <?= $canRecycle ? 'cursor-pointer hover:bg-[#38D3F2]/10' : 'cursor-not-allowed' ?>">

                                                    <img src="<?= e(item_image($item['image'])) ?>"
                                                        alt="<?= e($item['name']) ?>"
                                                        class="max-h-full max-w-full object-contain <?= $canRecycle ? '' : 'grayscale' ?>" />

                                                    <?php if ($isStackable && $itemQuantity > 1): ?>

                                                        <span class="pointer-events-none absolute -bottom-1 -right-1 z-10 border border-[#335069] bg-[#16B4D8] px-1 text-xs font-bold tabular-nums text-[#06222C]">
                                                            x<?= e($itemQuantity) ?>
                                                        </span>

                                                    <?php endif; ?>

                                                </button>

                                            </div>

                                        <?php elseif (empty($occupiedCells[$i][$j])): ?>

                                            <div class="min-h-0 min-w-0 border border-[#243041] bg-[#0B1017] transition-colors hover:border-[#263244]"
                                                style="grid-column: <?= e($j + 1) ?>; grid-row: <?= e($i + 1) ?>;">
                                            </div>

                                        <?php endif; ?>

                                    <?php endfor; ?>

                                <?php endfor; ?>

                            </div>

                        </div>

                        <div class="border-t border-[#263244] bg-[#161D28] p-3 sm:p-4">

                            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                                <div class="min-w-0">

                                    <p class="text-xs font-medium text-[#8A97AA]">
                                        Selecionados para reciclagem
                                    </p>

                                    <p class="mt-2 text-sm font-bold text-[#38D3F2]">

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
                                    class="inline-flex min-h-9 cursor-pointer items-center justify-center border border-[#263244] bg-[#121821] px-3 py-2 text-xs font-semibold text-[#C9D3E0] transition-colors hover:border-[#38D3F2] hover:text-[#E8EEF6]">

                                    Limpar seleção

                                </button>

                            </div>

                            <button type="submit"
                                :disabled="selected.length === 0 || isSubmitting"
                                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center bg-[#16B4D8] px-4 py-3 text-sm font-bold uppercase text-[#06222C] transition-colors hover:bg-[#3CCBEA] disabled:cursor-not-allowed disabled:border disabled:border-[#263244] disabled:bg-[#1C2533] disabled:text-[#7F8C9F]">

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

                <div class="border border-[#263244] bg-[#121821] p-4">

                    <h3 class="text-sm font-semibold uppercase text-[#38D3F2]">
                        Informações da reciclagem
                    </h3>

                    <p class="mt-3 text-xs leading-6 text-[#8A97AA]">
                        Apenas itens que correspondem a uma regra ativa e cumprem os requisitos de level e atributos podem ser selecionados.
                    </p>

                    <p class="mt-2 text-xs leading-6 text-[#8A97AA]">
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
