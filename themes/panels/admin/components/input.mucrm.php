<div class="mb-5">
    <label for="<?= e($model) ?>" class="block text-zinc-700 text-xs font-medium tracking-wider mb-2"> <?= e($label) ?> </label>

    <input
        type="<?= e($type ?? 'text') ?>"
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        value="<?= e(old($model, $value ?? '')) ?>"
        placeholder="<?= e($placeholder) ?>"
        autocomplete="off"
        class="w-full bg-zinc-100 border border-zinc-300 rounded-md py-2.5 px-4 transition-all duration-200 placeholder:text-zinc-600 outline-none focus:outline-none text-sm focus:bg-zinc-150 focus:ring-1 focus:ring-zinc-200"
    />

    <span class="text-xs text-red-500"><?= e(error($model)) ?></span>
</div>
