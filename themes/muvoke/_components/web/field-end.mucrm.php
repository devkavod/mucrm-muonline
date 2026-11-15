<?php
/* Fecha o campo aberto por _components.web.field-start. Params: name, hint, suffix (HTML opcional do botão à direita). */
$name   = $name ?? '';
$hint   = $hint ?? '';
$suffix = $suffix ?? '';
$error  = $name !== '' ? error($name) : '';
?>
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
