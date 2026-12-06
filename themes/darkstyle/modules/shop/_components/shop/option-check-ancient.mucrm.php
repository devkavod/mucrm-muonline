
<div class="group flex min-h-11 items-center gap-3 border border-[#1a1a1a] bg-[#0E0E0E] px-3 py-2.5 transition-colors hover:border-[#444444] hover:bg-[#0d0d0d] focus-within:border-[#444444]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#444444] bg-[#101010] accent-[#666666] focus:ring-2 focus:ring-[#666666]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#9A9A9A] transition-colors group-hover:text-[#EFEFEF] peer-checked:text-[#FFFFFF]">

        <?= e($label) ?>

    </label>

</div>
