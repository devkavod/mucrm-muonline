
<?php
$variant = $variant ?? 'default';

$styles = $variant === 'danger'
    ? 'bg-red-600 text-white'
    : 'bg-[#18181B] text-white';
?>

<span
    role="tooltip"
    class="pointer-events-none absolute bottom-full left-1/2 z-50 mb-2 hidden max-w-56 -translate-x-1/2 rounded-md px-3 py-2 text-center text-xs font-medium leading-5 shadow-lg shadow-black/10 group-hover/btn:block group-focus-within/btn:block <?= e($styles) ?>">

    <?= e($label) ?>

</span>
