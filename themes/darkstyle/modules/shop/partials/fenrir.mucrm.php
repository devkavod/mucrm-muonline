<?php
$fenrir_color = [
    'red' => 'text-[#FF6B6B]',
    'black' => 'text-[#C8C8C8]',
    'blue' => 'text-[#FFFFFF]',
    'golden' => 'text-[#F5C542]',
][$fenrir['type']] ?? 'text-[#C8C8C8]';
?>

<div class="border border-[#161616] bg-[#101010] p-3 sm:p-4">

    <h4 class="text-xs font-bold uppercase tracking-wide text-[#FFFFFF]">
        Atributos
    </h4>

    <p class="mt-3 text-sm font-bold <?= e($fenrir_color) ?>">
        <?= e($fenrir['label']) ?>
    </p>

    <?php if ($fenrir['skill'] !== ''): ?>

        <p class="mt-2 text-xs leading-5 text-[#D4D4D4]">
            <?= e($fenrir['skill']) ?>
        </p>

    <?php endif; ?>

    <ul class="mt-2 space-y-1">

        <?php foreach ($fenrir['stats'] as $stat): ?>

            <li class="text-xs leading-5 text-[#FFFFFF]">
                <?= e($stat) ?>
            </li>

        <?php endforeach; ?>

    </ul>

</div>
