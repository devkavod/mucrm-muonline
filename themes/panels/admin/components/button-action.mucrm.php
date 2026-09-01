<a
    href="<?= e(to($route, isset($params) ? $params : [])) ?>"
    class="flex capitalize size-max items-center gap-2 px-5 py-2.5 rounded-md text-white bg-zinc-800 hover:bg-zinc-950 text-sm font-medium duration-200">
    <i data-lucide="<?= e($icon) ?>" class="w-4 h-4"></i>
    <span><?= e($label) ?></span>
</a>
