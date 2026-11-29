<?php
$fenrir_color = [
    'red' => 'text-[#C0392B]',
    'black' => 'text-[#4A4038]',
    'blue' => 'text-[#B3261E]',
    'golden' => 'text-[#A8741A]',
][$fenrir['type']] ?? 'text-[#4A4038]';
?>

<div class="border border-[#EAE4DA] bg-[#FAF7F2] p-3 sm:p-4">

    <h4 class="text-xs font-bold uppercase tracking-wide text-[#B3261E]">
        Atributos
    </h4>

    <p class="mt-3 text-sm font-bold <?= e($fenrir_color) ?>">
        <?= e($fenrir['label']) ?>
    </p>

    <?php if ($fenrir['skill'] !== ''): ?>

        <p class="mt-2 text-xs leading-5 text-[#3B332C]">
            <?= e($fenrir['skill']) ?>
        </p>

    <?php endif; ?>

    <ul class="mt-2 space-y-1">

        <?php foreach ($fenrir['stats'] as $stat): ?>

            <li class="text-xs leading-5 text-[#B3261E]">
                <?= e($stat) ?>
            </li>

        <?php endforeach; ?>

    </ul>

</div>
