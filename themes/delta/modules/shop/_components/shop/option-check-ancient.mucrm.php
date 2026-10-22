
<div class="group flex min-h-11 items-center gap-3 rounded-md border border-white/10 bg-[#1C1D21] px-3 py-2.5 transition-colors hover:border-[#806348] hover:bg-[#252321] focus-within:border-[#C49B6B]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded border-white/20 bg-[#101114] accent-[#C49B6B] focus:ring-2 focus:ring-[#C49B6B]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#AAA5A1] transition-colors group-hover:text-[#E8D4B9] peer-checked:text-[#E8C294]">

        <?= e($label) ?>

    </label>

</div>
