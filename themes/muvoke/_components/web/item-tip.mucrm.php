<?php
/*
 * Imagem do item com tooltip ao passar o mouse (ItemTip.vue + bindTip).
 * Params: item (market_item / item com ->details, ->tooltip_html), name, image (URL),
 *         note (texto extra), class (classes da <img>), wrap (classes do wrapper).
 */
require_once base_path('themes/muvoke/_helpers.php');

/* Aceita objeto (market_item com ->details) ou array plano (itens do baú). */
$item      = is_array($item) ? (object) $item : $item;
$details   = (array) ($item->details ?? []);
$excellent = (bool) ($item->is_excellent ?? $details['is_excellent'] ?? false);
$ancient   = (bool) ($item->is_ancient ?? $details['is_ancient'] ?? false);
$fenrir    = (bool) ($item->is_fenrir ?? $details['is_fenrir'] ?? false);
$stackable = (bool) ($item->is_stackable ?? $details['is_stackable'] ?? false);
$quantity  = (int) ($item->quantity ?? $details['quantity'] ?? 1);
$level     = (int) ($item->level ?? $details['level'] ?? 0);
$html      = (string) ($item->tooltip_html ?? '');
$details['fenrir_type'] = $item->fenrir_type ?? $details['fenrir_type'] ?? 'red';
$name      = $name ?? '';
$image     = $image ?? '';
$note      = $note ?? '';
$class     = $class ?? 'max-h-20 max-w-20 object-contain';
$wrap      = $wrap ?? 'relative inline-flex cursor-help';

$border = match (true) {
    $fenrir    => 'border-orange-500/40 shadow-orange-950/50',
    $ancient   => 'border-yellow-500/40 shadow-yellow-950/50',
    $excellent => 'border-sky-500/40 shadow-sky-950/50',
    default    => 'border-zinc-800/80 shadow-2xl',
};

$frame = match (true) {
    $fenrir    => 'border-orange-500/30 bg-orange-900/10',
    $ancient   => 'border-yellow-500/30 bg-yellow-900/10',
    $excellent => 'border-sky-500/30 bg-sky-900/10',
    default    => 'border-zinc-800 bg-zinc-900/40',
};

$tone = match (true) {
    $ancient   => 'rounded bg-sky-800 px-2 font-bold text-green-300',
    $fenrir    => muvoke_fenrir_tone((string) ($details['fenrir_type'] ?? 'red')) . ' font-bold',
    $excellent => 'font-bold text-sky-400',
    default    => 'font-medium text-zinc-100',
};
?>
<div x-data="muvokeTip()" class="<?= e($wrap) ?>" @mouseenter="enter($event)" @mousemove="move($event)" @mouseleave="leave()">
    <img src="<?= e($image) ?>" alt="<?= e($name) ?>" class="<?= e($class) ?>" />

    <template x-teleport="body">
        <div x-show="show" x-cloak x-ref="tip" :style="`left: ${posX}px; top: ${posY}px;`"
            class="pointer-events-none fixed z-50 min-w-[240px] max-w-md rounded border bg-zinc-950/95 p-4 text-sm backdrop-blur-sm <?= e($border) ?>">
            <div class="mb-2 flex flex-col items-center border-b border-zinc-800 pb-2 text-center">
                <div class="flex size-20 items-center justify-center rounded border p-2 <?= e($frame) ?>">
                    <img src="<?= e($image) ?>" alt="" class="h-full w-full object-contain" />
                </div>
                <h3 class="mt-2 leading-tight <?= e($tone) ?>"><?= e($name) ?></h3>
                <p class="mt-0.5 text-[11px] font-semibold tracking-wider text-zinc-400">
                    <?= $stackable ? 'Quantidade: ' . e($quantity) : 'Level: +' . e($level) ?>
                </p>
            </div>
            <?php if ($html !== '' && !$stackable): ?>
                <div class="space-y-1 text-center text-xs font-medium tracking-wide"><?= $html ?></div>
            <?php endif; ?>
            <?php if ($note !== ''): ?>
                <p class="mt-2 text-center text-[11px] text-zinc-400"><?= e($note) ?></p>
            <?php endif; ?>
        </div>
    </template>
</div>
