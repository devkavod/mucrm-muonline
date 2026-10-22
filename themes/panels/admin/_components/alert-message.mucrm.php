<?php if ($flash = flash_message()): ?>

    <?php
    $variants = [
        'warning' => [
            'icon' => 'alert-circle',
            'container' => 'border-amber-200 bg-amber-50/60',
            'icon_color' => 'bg-amber-100 text-amber-600',
            'text_color' => 'text-amber-900',
        ],
        'error' => [
            'icon' => 'x-circle',
            'container' => 'border-red-200 bg-red-50/60',
            'icon_color' => 'bg-red-100 text-red-600',
            'text_color' => 'text-red-900',
        ],
        'success' => [
            'icon' => 'check-circle',
            'container' => 'border-emerald-200 bg-emerald-50/60',
            'icon_color' => 'bg-emerald-100 text-emerald-600',
            'text_color' => 'text-emerald-900',
        ],
    ];

    $variant = $variants[$flash['type'] ?? ''] ?? null;
    ?>

    <?php if ($variant): ?>

        <div role="alert" class="flex items-start gap-3 rounded-lg border px-4 py-3.5 <?= e($variant['container']) ?>">

            <div class="flex size-9 shrink-0 items-center justify-center rounded-md <?= e($variant['icon_color']) ?>">

                <i data-lucide="<?= e($variant['icon']) ?>" class="size-4"></i>

            </div>

            <div class="flex min-h-9 min-w-0 flex-1 items-center">

                <p class="break-words text-sm font-medium leading-6 <?= e($variant['text_color']) ?>">
                    <?= e($flash['message']) ?>
                </p>

            </div>

        </div>

    <?php endif; ?>

<?php endif; ?>