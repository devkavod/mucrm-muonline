<?php
$fenrir_color = [
    'red' => 'text-[#FF6B6B]',
    'black' => 'text-[#C8B3DC]',
    'blue' => 'text-[#873BEF]',
    'golden' => 'text-[#F5C542]',
][$fenrir['type']] ?? 'text-[#C8B3DC]';
?>

<div class="border border-[#2E1940] bg-[#20112D] p-3 sm:p-4">

    <h4 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
        Atributos
    </h4>

    <p class="mt-3 text-sm font-bold <?= e($fenrir_color) ?>">
        <?= e($fenrir['label']) ?>
    </p>

    <?php if ($fenrir['skill'] !== ''): ?>

        <p class="mt-2 text-xs leading-5 text-[#D5C3E6]">
            <?= e($fenrir['skill']) ?>
        </p>

    <?php endif; ?>

    <ul class="mt-2 space-y-1">

        <?php foreach ($fenrir['stats'] as $stat): ?>

            <li class="text-xs leading-5 text-[#873BEF]">
                <?= e($stat) ?>
            </li>

        <?php endforeach; ?>

    </ul>

</div>
