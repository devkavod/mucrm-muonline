<?php if ($flash = flash_message()): ?>
    <?php if ($flash['type'] == 'warning'): ?>
        <div
            class="flex items-center gap-2 p-3 bg-yellow-50 text-yellow-700 border border-yellow-200 rounded text-sm font-semibold">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
            <span><?= e($flash['message']) ?></span>
        </div>
    <?php endif; ?> <?php if ($flash['type'] == 'error'): ?>
        <div
            class="flex items-center gap-2 p-3 mb-2 bg-red-50 text-red-700 border border-red-200 rounded text-sm font-semibold">
            <i data-lucide="x-circle" class="w-4 h-4"></i>
            <span><?= e($flash['message']) ?></span>
        </div>
    <?php endif; ?> <?php if ($flash['type'] == 'success'): ?>
        <div
            class="flex items-center gap-2 p-3 bg-green-50 text-green-700 border border-green-200 rounded text-sm font-semibold">
            <i data-lucide="check-circle" class="w-4 h-4"></i>
            <span><?= e($flash['message']) ?></span>
        </div>
    <?php endif; ?>
<?php endif; ?>