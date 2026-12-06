
<div class="group flex min-h-11 items-center gap-3 border border-[#D7DEDF] bg-[#F7F9FA] px-3 py-2.5 transition-colors hover:border-[#34989D] hover:bg-[#FFFFFF] focus-within:border-[#34989D]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#B5C0C1] bg-[#F4F8F8] accent-[#34989D] focus:ring-2 focus:ring-[#34989D]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#6E7576] transition-colors group-hover:text-[#202525] peer-checked:text-[#34989D]">

        <?= e($label) ?>

    </label>

</div>
