<?php $url = to($route); ?>

<a
    href="<?= e($url) ?>"
    x-data="{ isActive: window.location.href === '<?= e($url) ?>' }"
    :class="isActive ? 'bg-zinc-900 text-zinc-50 border-zinc-900 shadow-md shadow-zinc-200' : 'text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 border-transparent'"
    class="flex items-center gap-3 px-4 py-2 text-[13px] font-semibold transition-all rounded-lg border group mb-1">
    <div
        :class="isActive ? 'text-white' : 'text-zinc-500 group-hover:text-zinc-900'"
        class="transition-colors flex items-center justify-center">
        <i data-lucide="<?= e($icon) ?>" class="w-4 h-4"></i>
    </div>

    <span class="tracking-tight"><?= e($label) ?></span>
</a>
