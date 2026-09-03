<?php
$variant = $variant ?? 'default';
$bg      = ($variant === 'danger') ? 'bg-red-600' : 'bg-zinc-900';
?>
<span class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 pointer-events-none hidden group-hover/btn:block <?= e($bg) ?> text-[10px] text-white px-2 py-1 rounded shadow-xl whitespace-nowrap z-50"><?= e($label) ?></span>
