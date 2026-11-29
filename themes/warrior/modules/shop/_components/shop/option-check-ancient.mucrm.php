
<div class="group flex min-h-11 items-center gap-3 border border-[#E4DDD2] bg-[#FBF9F6] px-3 py-2.5 transition-colors hover:border-[#B3261E] hover:bg-[#FFFFFF] focus-within:border-[#B3261E]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#C9BEAD] bg-[#FAF7F2] accent-[#B3261E] focus:ring-2 focus:ring-[#B3261E]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#7C7268] transition-colors group-hover:text-[#2A211B] peer-checked:text-[#B3261E]">

        <?= e($label) ?>

    </label>

</div>
