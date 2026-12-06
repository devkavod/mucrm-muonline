
<div class="group flex min-h-11 items-center gap-3 border border-[#263244] bg-[#141B25] px-3 py-2.5 transition-colors hover:border-[#38D3F2] hover:bg-[#121821] focus-within:border-[#38D3F2]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#335069] bg-[#161D28] accent-[#38D3F2] focus:ring-2 focus:ring-[#38D3F2]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#8A97AA] transition-colors group-hover:text-[#E8EEF6] peer-checked:text-[#38D3F2]">

        <?= e($label) ?>

    </label>

</div>
