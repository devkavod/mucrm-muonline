<?php
$fenrir_color = [
    'red' => 'text-red-400',
    'black' => 'text-zinc-300',
    'blue' => 'text-blue-400',
    'golden' => 'text-yellow-400',
][$fenrir['type']] ?? 'text-zinc-300';
?>

<div class="border border-[var(--ml-line)] bg-[var(--ml-panel)] p-3 sm:p-4">

    <h4 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
        Atributos
    </h4>

    <p class="mt-3 text-sm font-bold <?= e($fenrir_color) ?>">
        <?= e($fenrir['label']) ?>
    </p>

    <?php if ($fenrir['skill'] !== ''): ?>

        <p class="mt-2 text-xs leading-5 text-[#d7d2c8]">
            <?= e($fenrir['skill']) ?>
        </p>

    <?php endif; ?>

    <ul class="mt-2 space-y-1">

        <?php foreach ($fenrir['stats'] as $stat): ?>

            <li class="text-xs leading-5 text-[var(--ml-gold)]">
                <?= e($stat) ?>
            </li>

        <?php endforeach; ?>

    </ul>

</div>
