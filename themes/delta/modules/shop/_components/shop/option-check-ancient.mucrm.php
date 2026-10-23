
<div class="group flex min-h-11 items-center gap-3 border border-[#3C3C39] bg-[#1A1919] px-3 py-2.5 transition-colors hover:border-[#0D74BC] hover:bg-[#252424] focus-within:border-[#0D74BC]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#555555] bg-[#101010] accent-[#0D74BC] focus:ring-2 focus:ring-[#0D74BC]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#9D9D9D] transition-colors group-hover:text-white peer-checked:text-[#BAD8ED]">

        <?= e($label) ?>

    </label>

</div>
