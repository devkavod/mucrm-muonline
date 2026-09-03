<?php if ($flash = flash_message()): ?>
<?php if ($flash['type'] == 'warning'): ?>
<div class="flex items-center gap-2 p-3 mb-2 bg-yellow-500/10 text-yellow-400 border border-yellow-500/20 rounded text-sm font-semibold">
    <i data-lucide="alert-circle" class="w-4 h-4"></i>
    <span><?= e($flash['message']) ?></span>
</div>
<?php endif; ?>

<?php if ($flash['type'] == 'error'): ?>
<div class="flex items-center gap-2 p-3 mb-2 bg-red-500/10 text-red-400 border border-red-500/20 rounded text-sm font-semibold">
    <i data-lucide="x-circle" class="w-4 h-4"></i>
    <span><?= e($flash['message']) ?></span>
</div>
<?php endif; ?>

<?php if ($flash['type'] == 'success'): ?>
<div class="flex items-center gap-2 p-3 mb-2 bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 rounded text-sm font-semibold">
    <i data-lucide="check-circle" class="w-4 h-4"></i>
    <span><?= e($flash['message']) ?></span>
</div>
<?php endif; ?>
<?php endif; ?>
