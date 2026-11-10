<div class="mb-4">
    <label for="<?= e($model) ?>" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-zinc-300"><?= e($label) ?></label>

    <input
        type="<?= e($type) ?>"
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        value="<?= e(old($model)) ?>"
        placeholder="<?= e($placeholder) ?>"
        autocomplete="off"
        class="block h-11 w-full rounded-sm border border-zinc-800 bg-zinc-900 px-3.5 text-sm text-white outline-none transition-colors placeholder:text-zinc-500 focus:border-brand-500/60" />

    <?php if ($weosErr = error($model)): ?><span class="mt-1 block text-xs text-red-400"><?= e($weosErr) ?></span><?php endif; ?>
</div>
