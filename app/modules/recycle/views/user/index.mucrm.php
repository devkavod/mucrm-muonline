<div class="bg-zinc-950 text-zinc-400 pb-8" x-data="recycleVault()">
    <?= view('components.web.title', ['title' => 'Reciclar Itens']) ?>

    <div class="flex items-center gap-2 justify-center my-6">
        <a href="<?= e(to('user.panel')) ?>"
            class="flex items-center gap-2 px-4 py-2 rounded-md border border-zinc-800 text-xs font-bold uppercase tracking-widest text-zinc-500 hover:text-zinc-100 hover:bg-zinc-900 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Voltar
        </a>
    </div>

    <div class="px-4 mb-2"><?= view('components.web.alert-message') ?></div>

    <?php if ($blocked): ?>
        <div class="p-4 max-w-md mx-auto">
            <p class="bg-yellow-500/10 border border-yellow-800 rounded-xl p-4 text-center text-yellow-100 text-sm font-semibold">
                Você precisa deslogar sua conta no jogo para reciclar itens!
            </p>
        </div>
    <?php else: ?>
        <div class="max-w-md mx-auto px-4 space-y-4">
            <div class="bg-zinc-900/60 border border-zinc-800 rounded-xl p-4 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Selecionados</p>
                    <p class="text-zinc-100 font-bold text-lg" x-text="selected.length">0</p>
                </div>
                <div class="text-right">
                    <p class="text-[10px] uppercase font-black text-zinc-500 tracking-widest">Total a receber</p>
                    <p class="text-emerald-400 font-bold text-sm" x-text="rewardSummary || '—'">—</p>
                </div>
            </div>

            <form action="<?= e(to('plugins.recycle.process')) ?>" method="POST" @submit="if(selected.length === 0) { $event.preventDefault(); alert('Selecione ao menos um item válido.'); }">
                <?= csrf() ?>
                <template x-for="hex in selected" :key="hex">
                    <input type="hidden" name="hexes[]" :value="hex">
                </template>

                <div class="p-2 grid grid-cols-8 gap-1 bg-zinc-900/50 border border-zinc-800 rounded-xl shadow-2xl">
                    <?php for ($i = 0; $i < $vaultLines; $i++): ?>
                        <?php for ($j = 0; $j < 8; $j++): ?>
                            <?php if (isset($vaultItems[$i][$j])): ?>
                                <?php
                                $item = $vaultItems[$i][$j];
                                $canRecycle = !empty($item['recycle_valid']);
                                $reason = $item['recycle_reason'] ?? 'Item não elegível para reciclagem.';
                                ?>
                                <div
                                    class="bg-zinc-950/80 border rounded flex items-center justify-center relative select-none transition-all
                        <?= e($canRecycle ? 'border-emerald-700/60 hover:border-emerald-500 cursor-pointer' : 'border-zinc-800 opacity-60 cursor-not-allowed') ?>
                        <?= e(!empty($item['is_ancient']) ? 'bg-yellow-950/10' : (!empty($item['is_excellent']) ? 'bg-blue-950/20' : '')) ?>"
                                    style="grid-column: span <?= e($item['x']) ?>; grid-row: span <?= e($item['y']) ?>;"
                                    title="<?= e($canRecycle ? ('Reciclar: +' . number_format($item['recycle_reward'], 0, ',', '.') . ' ' . ($item['recycle_coin_name'] ?? '')) : $reason) ?>"
                                    @click="<?= e($canRecycle ? "toggleItem('{$item['hex']}', {$item['recycle_reward']}, '{$item['recycle_coin_name']}', {$item['recycle_currency']})" : '') ?>">

                                    <div class="relative w-full h-full flex items-center justify-center p-1"
                                        :class="isSelected('<?= e($item['hex']) ?>') ? 'ring-2 ring-emerald-400 ring-inset rounded' : ''">
                                        <img src="<?= e(item_image($item['image'])) ?>"
                                            class="object-fit drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)] <?= e(!$canRecycle ? 'grayscale' : '') ?>"
                                            alt="<?= e($item['name']) ?>" />

                                        <?php if ($canRecycle): ?>
                                            <span x-show="isSelected('<?= e($item['hex']) ?>')" class="absolute top-0.5 right-0.5 bg-emerald-500 text-zinc-950 rounded-full p-0.5">
                                                <i data-lucide="check" class="w-3 h-3"></i>
                                            </span>
                                        <?php endif; ?>

                                        <?php if (!empty($item['is_stackable']) && ($item['quantity'] ?? 1) > 1): ?>
                                            <span class="absolute -bottom-1 -right-1 bg-[#d4af37] text-zinc-950 font-black text-[9px] px-1 py-0.5 rounded border border-zinc-900 shadow-md leading-none z-10">
                                                x<?= e($item['quantity']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (!$canRecycle): ?>
                                        <div class="absolute inset-0 flex items-end justify-center pb-1 pointer-events-none">
                                            <span class="text-[8px] font-bold uppercase text-red-400/90 bg-zinc-950/80 px-1 rounded">Bloqueado</span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    <?php endfor; ?>
                </div>

                <button type="submit"
                    class="mt-4 w-full bg-emerald-600 hover:bg-emerald-500 disabled:opacity-40 disabled:cursor-not-allowed text-white font-bold text-xs uppercase tracking-widest py-3 rounded-xl transition-all"
                    :disabled="selected.length === 0">
                    Reciclar itens selecionados
                </button>
            </form>

            <p class="text-[10px] text-zinc-600 text-center leading-relaxed">
                Apenas itens que correspondem a uma regra ativa e cumprem level e atributos permitidos podem ser selecionados.
            </p>
        </div>
    <?php endif; ?>
</div>

:scripts
<script>
    function recycleVault() {
        return {
            selected: [],
            rewards: {},
            get rewardSummary() {
                const parts = [];
                for (const [coin, amount] of Object.entries(this.rewards)) {
                    if (amount > 0) {
                        parts.push(amount.toLocaleString('pt-BR') + ' ' + coin);
                    }
                }
                return parts.join(' + ') || '';
            },
            isSelected(hex) {
                return this.selected.includes(hex);
            },
            toggleItem(hex, reward, coinName, currency) {
                const idx = this.selected.indexOf(hex);
                if (idx >= 0) {
                    this.selected.splice(idx, 1);
                    this.rewards[coinName] = (this.rewards[coinName] || 0) - reward;
                    if (this.rewards[coinName] <= 0) delete this.rewards[coinName];
                } else {
                    this.selected.push(hex);
                    this.rewards[coinName] = (this.rewards[coinName] || 0) + reward;
                }
            }
        };
    }
</script>
:endscripts