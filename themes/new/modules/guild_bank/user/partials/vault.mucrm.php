<?php
$gv          = $guildVault ?? ['map' => [], 'grid' => [], 'lines' => 15, 'page' => 1, 'pages' => 1];
$pv          = $personalVault;
$page        = (int) ($gv['page'] ?? 1);
$pages       = (int) ($gv['pages'] ?? 1);
$lines       = (int) ($gv['lines'] ?? 15);
$coinLabel   = $coinsCfg[$pageCoin]['name'] ?? 'Moedas';
$defaultChar = $ctx->memberChars[0]->Name ?? '';
?>
<?= view('Market.item.tooltip-loader') ?>

<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
        <p class="text-zinc-500">
            Capacidade total: <span class="text-zinc-200 font-semibold"><?= e($usedSlots) ?></span> /
            <?= e($totalCapacity) ?> células ·
            Páginas: <span class="text-zinc-200 font-semibold"><?= e($pages) ?></span>
        </p>
        <?php if (!empty($perms['is_master']) && (int) $pagePrice > 0): ?>
            <form method="POST" action="<?= e(to('plugins.guild_bank.purchase_page')) ?>" class="flex items-center gap-2">
                <?= csrf() ?>
                <button class="px-3 py-1.5 rounded bg-amber-800/80 hover:bg-amber-700 text-white text-[11px] font-semibold uppercase tracking-wider">
                    Comprar página (+<?= e(number_format($pagePrice, 0, ',', '.')) ?> <?= e($coinLabel) ?>)
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (!empty($online)): ?>
        <p class="text-xs text-amber-400 bg-amber-950/30 border border-amber-900/40 rounded px-3 py-2">
            Deslogue do jogo para mover itens entre os baús.
        </p>
    <?php elseif (empty($pv)): ?>
        <p class="text-xs text-zinc-500">Baú pessoal indisponível (deslogue do jogo).</p>
    <?php else: ?>

        <div class="flex flex-wrap items-center gap-2 justify-center">
            <span class="text-[10px] uppercase text-zinc-500 font-bold tracking-wider">Baú da Guild — página</span>
            <?php for ($p = 1; $p <= $pages; $p++): ?>
                <a href="<?= e(to('plugins.guild_bank.index', ['tab' => 'vault', 'page' => $p])) ?>"
                    class="px-2.5 py-1 rounded text-xs font-bold <?= $p === $page ? 'bg-blue-800 text-white' : 'bg-zinc-900 text-zinc-400 border border-zinc-800 hover:text-white' ?>">
                    <?= e($p) ?>
                </a>
            <?php endfor; ?>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
            <?php /* Baú pessoal */ ?>
            <div class="rounded border border-zinc-800 bg-zinc-900/40 p-3 space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-300 text-center">Baú Pessoal</h4>
                <?php
                $pLines = max(1, (int) ($pv['lines'] ?? 15));
                $pMap   = $pv['map'] ?? [];
                $pGrid  = $pv['grid'] ?? [];
                ?>
                <div class="grid w-full min-w-0 grid-cols-8 gap-0.5 bg-zinc-950/50 border border-zinc-800 rounded p-1.5"
                    style="grid-template-rows: repeat(<?= e($pLines) ?>, minmax(0, 1fr)); aspect-ratio: 8 / <?= e($pLines) ?>;">
                    <?php
                    for ($i = 0; $i < $pLines; $i++):
                        for ($j = 0; $j < 8; $j++):
                            if (isset($pMap[$i][$j])):
                                $item       = $pMap[$i][$j];
                                $canDeposit = !empty($perms['deposit_item']);
                                $itemWidth  = max(1, min(8 - $j, (int) ($item['x'] ?? 1)));
                                $itemHeight = max(1, min($pLines - $i, (int) ($item['y'] ?? 1)));
                                $borderCls  = !empty($item['is_ancient'])
                                    ? 'border-yellow-900/50 bg-yellow-950/10'
                                    : (!empty($item['is_excellent']) ? 'border-blue-900/50 bg-blue-950/20' : 'border-zinc-700/80 bg-zinc-950/80');
                                ?>
                                <div
                                    class="relative flex min-h-0 min-w-0 items-center justify-center border rounded select-none transition-colors <?= e($borderCls) ?>"
                                    style="grid-column: <?= e($j + 1) ?> / span <?= e($itemWidth) ?>; grid-row: <?= e($i + 1) ?> / span <?= e($itemHeight) ?>;"
                                    x-data="{ ...marketItemTooltip(), showModal: false }"
                                    @mouseenter="showItemTooltip()" @mouseleave="showTooltip = false"
                                    @mousemove="updatePos($event)">

                                    <div class="relative flex h-full w-full min-h-0 min-w-0 items-center justify-center p-0.5 <?= e($canDeposit ? 'cursor-pointer' : 'cursor-default') ?>"
                                        @click="<?= e($canDeposit ? 'showModal = true; showTooltip = false' : '') ?>">
                                        <img src="<?= e(item_image($item['image'] ?? null)) ?>"
                                            class="max-h-full max-w-full object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)]"
                                            alt="<?= e($item['display_name'] ?? $item['name'] ?? '') ?>" />
                                        <?php if (!empty($item['is_stackable']) && ($item['quantity'] ?? 1) > 1): ?>
                                            <span class="absolute -bottom-0.5 -right-0.5 bg-[#d4af37] text-zinc-950 font-black text-[9px] px-1 py-0.5 rounded border border-zinc-900 z-10 leading-none">
                                                x<?= e($item['quantity']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($canDeposit): ?>
                                        <template x-teleport="body">
                                            <div x-show="showModal" x-cloak
                                                class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                                                @click.self="showModal = false">
                                                <div class="bg-zinc-900 border border-zinc-700 rounded p-5 shadow-2xl w-full max-w-xs">
                                                    <h3 class="text-zinc-100 font-bold text-sm mb-1"><?= e($item['display_name'] ?? $item['name']) ?></h3>
                                                    <p class="text-[11px] text-zinc-500 mb-3">Depositar no Baú da Guild (página <?= e($page) ?>)</p>
                                                    <form method="POST" action="<?= e(to('plugins.guild_bank.deposit_item')) ?>" class="space-y-3">
                                                        <?= csrf() ?>
                                                        <input type="hidden" name="hex" value="<?= e($item['hex']) ?>" />
                                                        <input type="hidden" name="page" value="<?= e($page) ?>" />
                                                        <div>
                                                            <label class="text-[10px] uppercase text-zinc-500">Personagem</label>
                                                            <select name="character" class="w-full bg-zinc-950 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100" required>
                                                                <?php foreach ($ctx->memberChars as $c): ?>
                                                                    <option value="<?= e($c->Name) ?>" <?= $c->Name === $defaultChar ? 'selected' : '' ?>><?= e($c->Name) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <button class="w-full py-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 hover:from-brand-500 hover:to-brand-300 text-white text-xs font-bold uppercase tracking-wider">Depositar</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </template>
                                    <?php endif; ?>

                                    <template x-teleport="body">
                                        <div x-show="showTooltip" x-transition
                                            :style="`left: ${posX}px; top: ${posY}px;`"
                                            class="fixed z-50 pointer-events-none max-w-md bg-zinc-950/95 border <?= e(!empty($item['is_ancient']) ? 'border-yellow-500/40' : (!empty($item['is_excellent']) ? 'border-blue-500/40' : 'border-zinc-800/80')) ?> rounded p-4 backdrop-blur-sm text-sm min-w-[240px]">
                                            <div class="flex flex-col items-center border-b border-zinc-800 pb-2 mb-2 text-center">
                                                <div class="size-20 rounded border flex items-center justify-center p-2 <?= e(!empty($item['is_ancient']) ? 'border-yellow-500/30 bg-yellow-900/10' : (!empty($item['is_excellent']) ? 'border-blue-500/30 bg-blue-900/10' : 'border-zinc-800 bg-zinc-900/40')) ?>">
                                                    <img src="<?= e(item_image($item['image'] ?? null)) ?>" class="w-full h-full object-contain" alt="" />
                                                </div>
                                                <h3 class="font-medium leading-tight mt-2 <?= e(!empty($item['is_excellent']) ? 'text-blue-400 font-bold' : 'text-zinc-100') ?>">
                                                    <?= e($item['display_name'] ?? $item['name']) ?>
                                                </h3>
                                                <p class="text-[11px] text-zinc-400 mt-0.5">
                                                    <?php if (!empty($item['is_stackable'])): ?>
                                                        Quantidade: <?= e($item['quantity'] ?? 1) ?>
                                                    <?php else: ?>
                                                        Level: +<?= e($item['level'] ?? 0) ?>
                                                    <?php endif; ?>
                                                </p>
                                            </div>
                                            <?php if (empty($item['is_stackable']) && !empty($item['tooltip_html'])): ?>
                                                <div class="space-y-1 font-medium tracking-wide text-xs text-center">
                                                    <?= $item['tooltip_html'] ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </template>
                                </div>
                            <?php elseif (empty($pGrid[$i][$j])): ?>
                                <div class="min-h-0 min-w-0 bg-zinc-950/30 border border-zinc-800/40 rounded"
                                    style="grid-column: <?= e($j + 1) ?>; grid-row: <?= e($i + 1) ?>;"></div>
                            <?php endif;
                        endfor;
                    endfor; ?>
                </div>
                <?php if (empty($perms['deposit_item'])): ?>
                    <p class="text-[10px] text-center text-zinc-600">Sem permissão para depositar. Peça ao Guild Master.</p>
                <?php else: ?>
                    <p class="text-[10px] text-center text-zinc-600">Clique no item para depositar na guild.</p>
                <?php endif; ?>
            </div>

            <?php /* Baú da guild */ ?>
            <div class="rounded border border-zinc-800 bg-zinc-900/40 p-3 space-y-2">
                <h4 class="text-xs font-bold uppercase tracking-wider text-zinc-300 text-center">
                    Baú da Guild · Página <?= e($page) ?>/<?= e($pages) ?>
                </h4>
                <?php
                $gMap  = $gv['map'] ?? [];
                $gGrid = $gv['grid'] ?? [];
                ?>
                <div class="grid w-full min-w-0 grid-cols-8 gap-0.5 bg-zinc-950/50 border border-zinc-800 rounded p-1.5"
                    style="grid-template-rows: repeat(<?= e($lines) ?>, minmax(0, 1fr)); aspect-ratio: 8 / <?= e($lines) ?>;">
                    <?php
                    for ($i = 0; $i < $lines; $i++):
                        for ($j = 0; $j < 8; $j++):
                            if (isset($gMap[$i][$j])):
                                $item        = $gMap[$i][$j];
                                $isLocked    = !empty($item['locked']);
                                $isMaster    = !empty($perms['is_master']);
                                $canWithdraw = !empty($perms['withdraw_item']) && !$isLocked;
                                $canOpen     = $canWithdraw || $isMaster;
                                $itemWidth   = max(1, min(8 - $j, (int) ($item['x'] ?? 1)));
                                $itemHeight  = max(1, min($lines - $i, (int) ($item['y'] ?? 1)));
                                $borderCls   = !empty($item['is_ancient'])
                                    ? 'border-yellow-900/50 bg-yellow-950/10'
                                    : (!empty($item['is_excellent']) ? 'border-blue-900/50 bg-blue-950/20' : 'border-zinc-700/80 bg-zinc-950/80');
                                ?>
                                <div
                                    class="relative flex min-h-0 min-w-0 items-center justify-center border rounded select-none transition-colors <?= e($borderCls) ?>"
                                    style="grid-column: <?= e($j + 1) ?> / span <?= e($itemWidth) ?>; grid-row: <?= e($i + 1) ?> / span <?= e($itemHeight) ?>;"
                                    x-data="{ ...marketItemTooltip(), showModal: false }"
                                    @mouseenter="showItemTooltip()" @mouseleave="showTooltip = false"
                                    @mousemove="updatePos($event)">

                                    <div class="relative flex h-full w-full min-h-0 min-w-0 items-center justify-center p-0.5 <?= e($canOpen ? 'cursor-pointer' : 'cursor-default') ?>"
                                        @click="<?= e($canOpen ? 'showModal = true; showTooltip = false' : '') ?>">
                                        <img src="<?= e(item_image($item['image'] ?? null)) ?>"
                                            class="max-h-full max-w-full object-contain drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)] <?= e($isLocked ? 'opacity-50' : '') ?>"
                                            alt="" />
                                        <?php if (!empty($item['is_stackable']) && ($item['quantity'] ?? 1) > 1): ?>
                                            <span class="absolute -bottom-0.5 -right-0.5 bg-[#d4af37] text-zinc-950 font-black text-[9px] px-1 py-0.5 rounded border border-zinc-900 z-10 leading-none">
                                                x<?= e($item['quantity']) ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($isLocked): ?>
                                            <span class="absolute top-0.5 left-0.5 text-[8px] text-rose-400 font-bold">LOCK</span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($canOpen): ?>
                                        <template x-teleport="body">
                                            <div x-show="showModal" x-cloak
                                                class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                                                @click.self="showModal = false">
                                                <div class="bg-zinc-900 border border-zinc-700 rounded p-5 shadow-2xl w-full max-w-xs space-y-3">
                                                    <h3 class="text-zinc-100 font-bold text-sm"><?= e($item['display_name'] ?? $item['name']) ?></h3>

                                                    <?php if ($isLocked): ?>
                                                        <p class="text-[11px] text-rose-400">Item bloqueado — ninguém pode retirar.</p>
                                                    <?php elseif ($canWithdraw): ?>
                                                        <p class="text-[11px] text-zinc-500">Retirar para o baú pessoal</p>
                                                        <form method="POST" action="<?= e(to('plugins.guild_bank.withdraw_item')) ?>" class="space-y-3">
                                                            <?= csrf() ?>
                                                            <input type="hidden" name="item_id" value="<?= e($item['id']) ?>" />
                                                            <div>
                                                                <label class="text-[10px] uppercase text-zinc-500">Personagem</label>
                                                                <select name="character" class="w-full bg-zinc-950 border border-zinc-700 rounded px-2 py-1.5 text-sm text-zinc-100" required>
                                                                    <?php foreach ($ctx->memberChars as $c): ?>
                                                                        <option value="<?= e($c->Name) ?>"><?= e($c->Name) ?></option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                            <button class="w-full py-2 rounded bg-gradient-to-r from-brand-600 to-brand-400 hover:from-brand-500 hover:to-brand-300 text-white text-xs font-bold uppercase tracking-wider">Retirar</button>
                                                        </form>
                                                    <?php endif; ?>

                                                    <?php if ($isMaster): ?>
                                                        <form method="POST" action="<?= e(to('plugins.guild_bank.toggle_lock')) ?>">
                                                            <?= csrf() ?>
                                                            <input type="hidden" name="item_id" value="<?= e($item['id']) ?>" />
                                                            <button class="w-full py-2 rounded text-xs font-bold uppercase tracking-wider <?= e($isLocked ? 'bg-gradient-to-r from-brand-600 to-brand-400 hover:from-brand-500 hover:to-brand-300 text-white' : 'bg-zinc-800 hover:bg-zinc-700 text-zinc-200 border border-zinc-600') ?>">
                                                                <?= $isLocked ? 'Desbloquear item' : 'Bloquear item' ?>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </template>
                                    <?php endif; ?>

                                    <template x-teleport="body">
                                        <div x-show="showTooltip" x-transition
                                            :style="`left: ${posX}px; top: ${posY}px;`"
                                            class="fixed z-50 pointer-events-none max-w-md bg-zinc-950/95 border <?= e(!empty($item['is_ancient']) ? 'border-yellow-500/40' : (!empty($item['is_excellent']) ? 'border-blue-500/40' : 'border-zinc-800/80')) ?> rounded p-4 backdrop-blur-sm text-sm min-w-[240px]">
                                            <div class="flex flex-col items-center border-b border-zinc-800 pb-2 mb-2 text-center">
                                                <div class="size-20 rounded border flex items-center justify-center p-2 <?= e(!empty($item['is_excellent']) ? 'border-blue-500/30 bg-blue-900/10' : 'border-zinc-800 bg-zinc-900/40') ?>">
                                                    <img src="<?= e(item_image($item['image'] ?? null)) ?>" class="w-full h-full object-contain" alt="" />
                                                </div>
                                                <h3 class="font-medium leading-tight mt-2 <?= e(!empty($item['is_excellent']) ? 'text-blue-400 font-bold' : 'text-zinc-100') ?>">
                                                    <?= e($item['display_name'] ?? $item['name']) ?>
                                                </h3>
                                                <p class="text-[10px] text-zinc-500 mt-1">por <?= e($item['deposited_by'] ?? '') ?></p>
                                            </div>
                                            <?php if (empty($item['is_stackable']) && !empty($item['tooltip_html'])): ?>
                                                <div class="space-y-1 font-medium tracking-wide text-xs text-center">
                                                    <?= $item['tooltip_html'] ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </template>
                                </div>
                            <?php elseif (empty($gGrid[$i][$j])): ?>
                                <div class="min-h-0 min-w-0 bg-zinc-950/30 border border-zinc-800/40 rounded"
                                    style="grid-column: <?= e($j + 1) ?>; grid-row: <?= e($i + 1) ?>;"></div>
                            <?php endif;
                        endfor;
                    endfor; ?>
                </div>
                <?php if (empty($perms['withdraw_item'])): ?>
                    <p class="text-[10px] text-center text-zinc-600">Sem permissão para retirar. Peça ao Guild Master.</p>
                <?php else: ?>
                    <p class="text-[10px] text-center text-zinc-600">Clique no item para retirar ao baú pessoal.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
