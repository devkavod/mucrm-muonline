
<div class="group flex min-h-11 items-center gap-3 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] px-3 py-2.5 transition-colors hover:border-[var(--ml-accent)] hover:bg-[var(--ml-surface)] focus-within:border-[var(--ml-accent)]">

    <input
        id="<?= e($name) ?>"
        type="checkbox"
        name="<?= e($name) ?>"
        value="1"
        x-model="<?= e($name) ?>"
        @change="toggleAncient('<?= e($name) ?>')"
        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[var(--ml-wood-edge)] bg-[var(--ml-panel)] accent-[var(--ml-accent)] focus:ring-2 focus:ring-[var(--ml-accent)]/30 focus:ring-offset-0"
    />

    <label
        for="<?= e($name) ?>"
        class="flex min-h-6 min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[var(--ml-mute)] transition-colors group-hover:text-[var(--ml-text)] peer-checked:text-[var(--ml-gold)]">

        <?= e($label) ?>

    </label>

</div>
