<?php
/*
 * Field + input (Field.vue). Compatível com o input do tema default (label, model, type, placeholder).
 * Extras: value, hint, icon (lucide), autocomplete, attrs (atributos HTML crus), required, suffix (HTML à direita).
 */
$model        = $model ?? ($name ?? '');
$label        = $label ?? '';
$type         = $type ?? 'text';
$placeholder  = $placeholder ?? '';
$hint         = $hint ?? '';
$icon         = $icon ?? '';
$autocomplete = $autocomplete ?? 'off';
$attrs        = $attrs ?? '';
$suffix       = $suffix ?? '';
$value        = $value ?? ($type === 'password' ? '' : old($model));
$error        = error($model);
?>
<label class="block <?= $error !== '' ? 'field-invalid' : '' ?>" for="<?= e($model) ?>">
    <?php if ($label !== ''): ?>
        <span class="mb-1.5 block font-display text-[11px] font-bold uppercase tracking-[0.08em] text-zinc-300"><?= e($label) ?></span>
    <?php endif; ?>
    <span class="field-control relative block <?= $icon !== '' ? 'has-icon' : '' ?> <?= $suffix !== '' ? 'has-suffix' : '' ?>">
        <?php if ($icon !== ''): ?>
            <i data-lucide="<?= e($icon) ?>" class="pointer-events-none absolute left-3.5 top-1/2 z-10 h-[17px] w-[17px] -translate-y-1/2 <?= $error !== '' ? 'text-blood-400' : 'text-zinc-500' ?>"></i>
        <?php endif; ?>
        <input type="<?= e($type) ?>" name="<?= e($model) ?>" id="<?= e($model) ?>" value="<?= e($value) ?>"
            placeholder="<?= e($placeholder) ?>" autocomplete="<?= e($autocomplete) ?>" <?= !empty($required) ? 'required' : '' ?>
            <?= $error !== '' ? 'aria-invalid="true"' : '' ?> <?= $attrs ?> />
        <?php if ($suffix !== ''): ?>
            <span class="absolute right-2 top-1/2 z-10 -translate-y-1/2"><?= $suffix ?></span>
        <?php endif; ?>
    </span>
    <?php if ($error !== ''): ?>
        <span class="mt-1.5 block text-xs text-blood-300"><?= e($error) ?></span>
    <?php elseif ($hint !== ''): ?>
        <span class="mt-1.5 block text-xs text-zinc-500"><?= e($hint) ?></span>
    <?php endif; ?>
</label>
