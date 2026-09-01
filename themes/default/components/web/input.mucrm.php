<div class="mb-5 space-y-2">
    <label for="<?= e($model) ?>" class="block text-zinc-400 text-xs font-medium tracking-wider mb-2"> <?= e($label) ?> </label>

    <input
        type="<?= e($type) ?>"
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        value="<?= e(old($model)) ?>"
        placeholder="<?= e($placeholder) ?>"
        autocomplete="off"
        class="w-full bg-zinc-900/50 border border-zinc-800 rounded-md py-2.5 px-4 text-zinc-100 text-sm transition-all duration-200 placeholder:text-zinc-600 outline-none focus:outline-none text-sm focus:border-zinc-500 focus:bg-zinc-900 focus:ring-1 focus:ring-zinc-500"
    />

    <span class="text-red-500 text-xs"><?= e(error($model)) ?></span>
</div>
