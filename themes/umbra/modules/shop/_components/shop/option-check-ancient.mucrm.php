
<div class="group flex min-h-11 items-center gap-3 border border-[#361e4c] bg-[#1D1029] px-3 py-2.5 transition-colors hover:border-[#873BEF] hover:bg-[#1a0e25] focus-within:border-[#873BEF]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#4e2676] bg-[#20112D] accent-[#873BEF] focus:ring-2 focus:ring-[#873BEF]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#9C82B2] transition-colors group-hover:text-[#EFE7F7] peer-checked:text-[#873BEF]">

        <?= e($label) ?>

    </label>

</div>
