
<?php
$url = to($route);
$path = parse_url($url, PHP_URL_PATH) ?: '/';
?>

<a
    href="<?= e($url) ?>"
    x-data="{
        isActive: window.location.pathname.replace(/\/+$/, '') === <?= e(json_encode(rtrim($path, '/') ?: '/')) ?>
    }"
    @popstate.window="isActive = window.location.pathname.replace(/\/+$/, '') === <?= e(json_encode(rtrim($path, '/') ?: '/')) ?>"
    @livewire:navigated.window="isActive = window.location.pathname.replace(/\/+$/, '') === <?= e(json_encode(rtrim($path, '/') ?: '/')) ?>"
    :aria-current="isActive ? 'page' : null"
    :class="isActive
        ? 'bg-[#18181B] text-white shadow-sm'
        : 'text-[#62626D] hover:bg-[#F1F1F3] hover:text-[#18181B]'"
    class="group relative flex min-h-10 items-center gap-3 overflow-hidden rounded-lg px-3 py-2.5 text-sm font-medium transition-colors">

    <span
        x-show="isActive"
        class="absolute inset-y-2 left-0 w-0.5 rounded-r-full bg-[#F97316]">
    </span>

    <span
        :class="isActive
            ? 'text-[#F97316]'
            : 'text-[#92929C] group-hover:text-[#F97316]'"
        class="flex shrink-0 items-center justify-center transition-colors">

        <i data-lucide="<?= e($icon) ?>" class="size-4"></i>

    </span>

    <span class="min-w-0 flex-1 truncate">
        <?= e($label) ?>
    </span>

</a>
