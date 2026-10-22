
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
    class="overflow-hidden rounded-xl border border-white/10 bg-[#151619] font-sans text-[#EDEAE6]">

    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/10 bg-[#1C1D21] px-5 py-4 sm:px-6">

        <div>

            <?= view('_components.web.title', ['title' => 'Reciclar Itens']) ?>

            <p class="mt-2 text-xs leading-5 text-[#969398]">
                Selecione itens do seu baú e troque por recompensas.
            </p>

        </div>

        <a href="<?= e(to('user.panel')) ?>"
            class="inline-flex min-h-10 items-center justify-center rounded-md border border-white/10 bg-[#25262A] px-4 py-2 text-xs font-semibold text-[#C6C1BE] transition-colors hover:border-[#A68055] hover:text-white">
            Voltar ao painel
        </a>

    </div>

    <div class="space-y-5 p-4 sm:p-6">

        <?= view('_components.web.alert-message') ?>

        <?php if ($blocked): ?>

            <div class="mx-auto max-w-md rounded-lg border border-[#80613F] bg-[#29241F] p-5">

                <h2 class="text-sm font-bold text-[#E8C294]">
                    Reciclagem indisponível
                </h2>

                <p class="mt-2 text-sm leading-6 text-[#C5B6A4]">
                    Você precisa deslogar sua conta no jogo para reciclar itens.
                </p>

                <p class="mt-2 text-xs leading-5 text-[#A79B8E]">
                    Após desconectar seu personagem, retorne a esta página para acessar os itens do baú.
                </p>

            </div>

        <?php else: ?>

            <div class="mx-auto w-full max-w-md space-y-4">

                <div class="grid grid-cols-2 gap-2">

                    <div class="rounded-lg border border-white/10 bg-[#1C1D21] p-4">

                        <p class="text-xs font-semibold uppercase tracking-wide text-[#A7A0A0]">
                            Itens selecionados
                        </p>

                        <p class="mt-3 text-2xl font-bold tabular-nums text-[#E8C294]"
                            x-text="selected.length">
                            0
                        </p>

                    </div>

                    <div class="min-w-0 rounded-lg border border-[#71583C] bg-[#29241F] p-4">

                        <p class="text-xs font-semibold uppercase tracking-wide text-[#C9A77D]">
                            Total a receber
                        </p>

                        <p class="mt-3 break-words text-sm font-bold leading-6 text-[#E8C294]"
                            x-text="rewardSummary || '—'">
                            —
                        </p>

                    </div>

                </div>

                <div class="overflow-hidden rounded-lg border border-white/10 bg-[#1C1D21]">

                    <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-[#222327] px-4 py-4">

                        <div>

                            <h2 class="text-sm font-bold text-[#F0ECE7]">
                                Seu Baú
                            </h2>

                            <p class="mt-1 text-xs leading-5 text-[#969398]">
                                Clique nos itens disponíveis para selecionar.
                            </p>

                        </div>

                        <span class="shrink-0 rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#D6AF80]">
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

                        <div class="p-3 sm:p-4">

                            <div class="grid grid-cols-8 gap-1 rounded-md border border-white/10 bg-[#101114] p-2"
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
                                                ? 'border-yellow-900/60 bg-yellow-950/10'
                                                : ($isExcellent
                                                    ? 'border-stone-900/60 bg-stone-950/10'
                                                    : 'border-[#34353B] bg-[#202125]');
                                            ?>

                                            <div class="relative flex min-h-0 min-w-0 items-center justify-center rounded-sm border transition-colors <?= $itemBorder ?> <?= $canRecycle ? 'hover:border-[#C49B6B]' : 'opacity-50' ?>"
                                                style="grid-column: <?= e($j + 1) ?> / span <?= e($itemWidth) ?>; grid-row: <?= e($i + 1) ?> / span <?= e($itemHeight) ?>;"
                                                title="<?= e($canRecycle ? ('Reciclar: +' . number_format((float) $item['recycle_reward'], 0, ',', '.') . ' ' . ($item['recycle_coin_name'] ?? '')) : $reason) ?>"
                                                :class="isSelected(<?= $slotExpression ?>) ? 'border-[#D7B083] bg-[#33291F] ring-1 ring-inset ring-[#C49B6B]' : ''">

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
                                                    class="relative flex h-full w-full items-center justify-center p-0.5 <?= $canRecycle ? 'cursor-pointer' : 'cursor-not-allowed' ?>">

                                                    <img src="<?= e(item_image($item['image'])) ?>"
                                                        alt="<?= e($item['name']) ?>"
                                                        class="max-h-full max-w-full object-contain <?= $canRecycle ? '' : 'grayscale' ?>" />

                                                    <?php if ($isStackable && $itemQuantity > 1): ?>

                                                        <span class="pointer-events-none absolute -bottom-1 -right-1 z-10 rounded-sm border border-[#9A784C] bg-[#C49B6B] px-1 text-xs font-bold tabular-nums text-[#171411]">
                                                            x<?= e($itemQuantity) ?>
                                                        </span>

                                                    <?php endif; ?>

                                                </button>

                                            </div>

                                        <?php elseif (empty($occupiedCells[$i][$j])): ?>

                                            <div class="min-h-0 min-w-0 rounded-sm border border-[#292A2F] bg-[#1B1C20]"
                                                style="grid-column: <?= e($j + 1) ?>; grid-row: <?= e($i + 1) ?>;">
                                            </div>

                                        <?php endif; ?>

                                    <?php endfor; ?>

                                <?php endfor; ?>

                            </div>

                        </div>

                        <div class="border-t border-white/10 bg-[#191A1E] p-4">

                            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                                <div>

                                    <p class="text-xs font-medium text-[#969196]">
                                        Selecionados para reciclagem
                                    </p>

                                    <p class="mt-1 text-sm font-bold text-[#E8C294]">
                                        <span x-text="selected.length">0</span>
                                        <span x-text="selected.length === 1 ? 'item' : 'itens'">itens</span>
                                    </p>

                                </div>

                                <button type="button"
                                    x-show="selected.length > 0"
                                    x-cloak
                                    @click="clearSelection()"
                                    class="rounded-md border border-white/10 bg-[#25262A] px-3 py-2 text-xs font-semibold text-[#BEB8B4] transition-colors hover:border-[#806348] hover:text-white">
                                    Limpar seleção
                                </button>

                            </div>

                            <button type="submit"
                                :disabled="selected.length === 0 || isSubmitting"
                                class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md border border-[#C39B6B] bg-[#BD9564] px-5 py-3 text-sm font-bold text-[#171411] transition-colors hover:border-[#E0B986] hover:bg-[#D4AE7D] disabled:cursor-not-allowed disabled:border-white/10 disabled:bg-[#34353B] disabled:text-[#858087]">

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

                <div class="rounded-lg border border-white/10 bg-[#1C1D21] p-4">

                    <h3 class="text-xs font-bold text-[#D8BB97]">
                        Informações da reciclagem
                    </h3>

                    <p class="mt-2 text-xs leading-6 text-[#AAA4A0]">
                        Apenas itens que correspondem a uma regra ativa e cumprem os requisitos de level e atributos podem ser selecionados.
                    </p>

                    <p class="mt-2 text-xs leading-6 text-[#AAA4A0]">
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
