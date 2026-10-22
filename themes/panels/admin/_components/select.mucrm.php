
<?php
$selectedValue = old($model, $value ?? '');
$fieldError = error($model);
?>

<div class="mb-5">

    <label
        for="<?= e($model) ?>"
        class="mb-2 block text-xs font-semibold text-[#52525B]">

        <?= e($label) ?>

    </label>

    <select
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        autocomplete="off"
        class="block min-h-11 w-full cursor-pointer rounded-lg border bg-white px-4 py-2.5 text-sm font-medium text-[#18181B] outline-none transition-colors hover:border-[#C4C4CC] focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/10 <?= $fieldError ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : 'border-[#E4E4E7]' ?>">

        <option
            value=""
            disabled
            <?= (string) $selectedValue === '' ? 'selected' : '' ?>>

            <?= e($placeholder ?? 'Selecione uma opção') ?>

        </option>

        <?php foreach ($options as $key => $val): ?>

            <option
                value="<?= e($key) ?>"
                <?= (string) $selectedValue === (string) $key ? 'selected' : '' ?>>

                <?= e($val) ?>

            </option>

        <?php endforeach; ?>

    </select>

    <?php if ($fieldError): ?>

        <p class="mt-2 text-xs font-medium text-red-600">
            <?= e($fieldError) ?>
        </p>

    <?php endif; ?>

</div>
