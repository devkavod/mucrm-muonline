<?php
/* modules/recycle/user/index.vue — reciclar itens do baú. Variáveis: $blocked, $vaultItems, $vaultLines. */
require_once base_path('themes/muvoke/_helpers.php');

$cells = muvoke_vault_cells($vaultItems ?? []);
$lines = max(1, (int) ($vaultLines ?? 15));

$eligible = [];
foreach ($cells as $cell) {
    $item = $cell['item'];

    if (!empty($item['recycle_valid']) && !empty($item['hex'])) {
        $eligible[$item['hex']] = [
            'reward' => (int) ($item['recycle_reward'] ?? 0),
            'coin'   => (string) (($item['recycle_coin_name'] ?? '') ?: 'Moedas'),
        ];
    }
}
?>
<?= view('_components.web.page-start', [
    'title'       => 'Reciclar itens',
    'description' => 'Troque itens do baú por moedas. Selecione os itens elegíveis e confirme.',
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
]) ?>
    <?php if (!empty($blocked)): ?>
        <p class="rounded-2xl border border-blood-500/40 bg-blood-950/50 px-5 py-4 text-center text-sm font-semibold text-blood-200">
            Saia do jogo (desconecte a conta) para reciclar itens.
        </p>
    <?php else: ?>
        <form action="<?= e(to('plugins.recycle.process')) ?>" method="POST" class="grid items-start gap-6 lg:grid-cols-[minmax(0,28rem)_1fr]"
            x-data="{
                selected: [],
                eligible: <?= muvoke_json($eligible) ?>,
                toggle(hex) { if (!this.eligible[hex]) return; this.selected = this.selected.includes(hex) ? this.selected.filter((h) => h !== hex) : [...this.selected, hex]; },
                get summary() {
                    const totals = {};
                    this.selected.forEach((hex) => { const e = this.eligible[hex]; if (e) totals[e.coin] = (totals[e.coin] || 0) + e.reward; });
                    return Object.entries(totals).map(([name, value]) => Number(value).toLocaleString('pt-BR') + ' ' + name).join(' + ');
                },
                get label() { return this.selected.length ? 'Reciclar ' + this.selected.length + (this.selected.length === 1 ? ' item' : ' itens') : 'Selecione os itens'; }
            }">
            <?= csrf() ?>
            <template x-for="hex in selected" :key="hex"><input type="hidden" name="hexes[]" :value="hex" /></template>

            <div class="grid grid-cols-8 gap-1 rounded-2xl border border-zinc-800 bg-black/40 p-3 shadow-[inset_0_0_30px_rgba(0,0,0,0.6)]"
                style="grid-template-rows: repeat(<?= $lines ?>, minmax(0, auto))">
                <?php for ($i = 0; $i < $lines; $i++): for ($j = 0; $j < 8; $j++): ?>
                    <div class="aspect-square rounded-md border border-zinc-800/40 bg-zinc-950/40" style="grid-column: <?= $j + 1 ?>; grid-row: <?= $i + 1 ?>"></div>
                <?php endfor; endfor; ?>

                <?php foreach ($cells as $cell): ?>
                    <?php
                    $item   = $cell['item'];
                    $can    = !empty($item['recycle_valid']) && !empty($item['hex']);
                    $hex    = (string) ($item['hex'] ?? '');
                    $name   = (string) ($item['display_name'] ?? $item['name'] ?? '');
                    $note   = $can
                        ? 'Reciclar: +' . muvoke_money($item['recycle_reward'] ?? 0) . ' ' . ($item['recycle_coin_name'] ?? '')
                        : (string) ($item['recycle_reason'] ?? 'Item não elegível para reciclagem.');
                    $frame  = !empty($item['is_ancient']) || !empty($item['details']['is_ancient']) ? 'bg-yellow-950/10'
                        : (!empty($item['is_excellent']) || !empty($item['details']['is_excellent']) ? 'bg-sky-950/20' : 'bg-zinc-950/80');
                    ?>
                    <div role="button" tabindex="0" <?= $can ? '@click="toggle(' . muvoke_json($hex) . ')" @keydown.enter="toggle(' . muvoke_json($hex) . ')"' : '' ?>
                        style="grid-column: <?= $cell['col'] + 1 ?> / span <?= $cell['x'] ?>; grid-row: <?= $cell['line'] + 1 ?> / span <?= $cell['y'] ?>;"
                        class="relative z-[1] flex select-none items-center justify-center rounded-md border p-1 transition-all <?= $frame ?> <?= $can ? 'cursor-pointer border-emerald-700/60 hover:border-emerald-400' : 'cursor-not-allowed border-zinc-800 opacity-50' ?>"
                        <?= $can ? ':class="selected.includes(' . muvoke_json($hex) . ') ? \'ring-2 ring-inset ring-emerald-400\' : \'\'"' : '' ?>>
                        <?= view('_components.web.item-tip', [
                            'item'  => $item,
                            'name'  => $name,
                            'image' => item_image($item['image'] ?? ''),
                            'note'  => $note,
                            'class' => 'max-h-full max-w-full object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]' . ($can ? '' : ' grayscale'),
                            'wrap'  => 'relative flex h-full w-full items-center justify-center',
                        ]) ?>
                        <?php if ($can): ?>
                            <span x-show="selected.includes(<?= muvoke_json($hex) ?>)" x-cloak class="absolute right-0.5 top-0.5 rounded-full bg-emerald-500 px-1 text-[9px] font-black text-zinc-950">✓</span>
                        <?php endif; ?>
                        <?php if (!empty($item['is_stackable']) && (int) ($item['quantity'] ?? 1) > 1): ?>
                            <span class="absolute -bottom-1 -right-1 z-10 rounded border border-zinc-900 bg-blue-400 px-1 py-0.5 text-[9px] font-black leading-none text-[#2a0c00]">x<?= e($item['quantity']) ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="space-y-4 lg:sticky lg:top-24">
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-zinc-800 bg-black/30 px-4 py-3">
                        <p class="text-xs text-zinc-500">Selecionados</p>
                        <p class="mt-0.5 font-display text-2xl font-extrabold text-white" x-text="selected.length">0</p>
                    </div>
                    <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/5 px-4 py-3">
                        <p class="text-xs text-zinc-500">Você recebe</p>
                        <p class="mt-0.5 font-display text-base font-extrabold text-emerald-400" x-text="summary || '—'">—</p>
                    </div>
                </div>
                <button type="submit" class="btn-primary btn-lg w-full" :disabled="!selected.length" x-text="label">Selecione os itens</button>
                <button type="button" x-show="selected.length" x-cloak class="btn-soft btn-sm w-full" @click="selected = []">Limpar seleção</button>
                <p class="text-xs leading-relaxed text-zinc-500">
                    Só podem ser selecionados itens que se encaixam em uma regra de reciclagem ativa e cumprem level e atributos exigidos.
                    Passe o mouse sobre o item para ver a recompensa ou o motivo do bloqueio.
                </p>
            </div>
        </form>
    <?php endif; ?>
<?= view('_components.web.page-end') ?>
