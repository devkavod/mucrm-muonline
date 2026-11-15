<?php
/*
 * Abre um campo (Field.vue). Feche com _components.web.field-end (mesmos parâmetros name/hint).
 * Params: label, name (para erro do servidor), hint, icon (nome lucide), suffix (bool: reserva espaço à direita).
 */
$label  = $label ?? '';
$name   = $name ?? '';
$icon   = $icon ?? '';
$suffix = !empty($suffix);
$error  = $name !== '' ? error($name) : '';
?>
<label class="block <?= $error !== '' ? 'field-invalid' : '' ?>">
    <?php if ($label !== ''): ?>
        <span class="mb-1.5 block font-display text-[11px] font-bold uppercase tracking-[0.08em] text-zinc-300"><?= e($label) ?></span>
    <?php endif; ?>
    <span class="field-control relative block <?= $icon !== '' ? 'has-icon' : '' ?> <?= $suffix ? 'has-suffix' : '' ?>">
        <?php if ($icon !== ''): ?>
            <i data-lucide="<?= e($icon) ?>" class="pointer-events-none absolute left-3.5 top-1/2 z-10 h-[17px] w-[17px] -translate-y-1/2 <?= $error !== '' ? 'text-blood-400' : 'text-zinc-500' ?>"></i>
        <?php endif; ?>
