<?php if ($flash = flash_message()): ?>
    <?php
    $weosAlert = [
        'warning' => ['class' => 'border-amber-400 text-amber-300', 'icon' => 'alert-circle'],
        'error'   => ['class' => 'border-red-500 text-red-400', 'icon' => 'x-circle'],
        'success' => ['class' => 'border-brand-400 text-brand-300', 'icon' => 'check-circle'],
    ][$flash['type']] ?? null;
    ?>
    <?php if ($weosAlert): ?>
        <div class="mb-3 flex items-center gap-2.5 border-l-2 bg-zinc-900 px-3.5 py-2.5 text-xs font-semibold <?= e($weosAlert['class']) ?>">
            <i data-lucide="<?= e($weosAlert['icon']) ?>" class="h-4 w-4 shrink-0"></i>
            <span><?= e($flash['message']) ?></span>
        </div>
    <?php endif; ?>
<?php endif; ?>
