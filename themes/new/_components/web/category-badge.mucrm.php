<?php
$hex   = strtolower(ltrim(trim((string) ($color ?? '')), '#'));
$valid = preg_match('/^[0-9a-f]{6}$/', $hex) === 1;
$light = $valid && (0.299 * hexdec(substr($hex, 0, 2))) + (0.587 * hexdec(substr($hex, 2, 2))) + (0.114 * hexdec(substr($hex, 4, 2))) > 150;
?>
<span class="flex h-16 w-24 shrink-0 items-center justify-center rounded-sm px-2 text-center text-[11px] font-bold uppercase leading-tight <?= e($valid ? 'bg-[#' . $hex . '] ' . ($light ? 'text-surface' : 'text-white') : 'bg-zinc-800 text-zinc-200') ?>"><?= e($name) ?></span>
