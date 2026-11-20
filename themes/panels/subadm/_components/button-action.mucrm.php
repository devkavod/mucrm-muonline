
<a
    href="<?= e(to($route, $params ?? [])) ?>"
    class="group inline-flex min-h-10 w-fit items-center justify-center gap-2.5 rounded-lg border border-[#18181B] bg-[#18181B] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:border-[#F97316] hover:bg-[#27272A]">

    <i
        data-lucide="<?= e($icon) ?>"
        class="size-4 shrink-0 text-[#F97316] transition-colors group-hover:text-[#FB923C]">
    </i>

    <span>
        <?= e($label) ?>
    </span>

</a>
