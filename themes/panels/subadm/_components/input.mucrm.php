
<div class="mb-5">

    <label
        for="<?= e($model) ?>"
        class="mb-2 block text-xs font-semibold text-[#52525B]">

        <?= e($label) ?>

    </label>

    <input
        type="<?= e($type ?? 'text') ?>"
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        value="<?= e(old($model, $value ?? '')) ?>"
        placeholder="<?= e($placeholder ?? '') ?>"
        autocomplete="off"
        class="block min-h-11 w-full rounded-lg border border-[#E4E4E7] bg-white px-4 py-2.5 text-sm font-medium text-[#18181B] outline-none transition-colors placeholder:font-normal placeholder:text-[#A1A1AA] hover:border-[#C4C4CC] focus:border-[#F97316] focus:ring-2 focus:ring-[#F97316]/10 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-[#F4F4F5] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#52525B] <?= error($model) ? 'border-red-400 focus:border-red-500 focus:ring-red-500/10' : '' ?>"
    />

    <?php if (error($model)): ?>

        <p class="mt-2 text-xs font-medium text-red-600">
            <?= e(error($model)) ?>
        </p>

    <?php endif; ?>

</div>
