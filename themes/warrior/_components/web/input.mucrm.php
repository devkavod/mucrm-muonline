
<?php
$isPassword = ($type ?? 'text') === 'password';
$hasError = (string) error($model) !== '';

$autocomplete = match ($model) {
    'name' => 'given-name',
    'account', 'username' => 'username',
    'email' => 'email',
    'password', 'password_confirmation' => 'new-password',
    default => 'off',
};
?>

<div class="mb-4 min-w-0 space-y-2">

    <label for="<?= e($model) ?>"
        class="block text-xs font-semibold uppercase tracking-wide text-[#7C7268]">
        <?= e($label) ?>
    </label>

    <input
        type="<?= e($type ?? 'text') ?>"
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        value="<?= $isPassword ? '' : e(old($model)) ?>"
        placeholder="<?= e($placeholder ?? '') ?>"
        autocomplete="<?= e($autocomplete) ?>"
        <?= $hasError ? 'aria-invalid="true"' : '' ?>
        class="h-11 w-full min-w-0 rounded-none border bg-[#F7F3EE] px-3 text-sm text-[#2A211B] outline-none transition-colors placeholder:text-[#9A9086] <?= $hasError
            ? 'border-[#CE583A] focus:border-[#F65151]'
            : 'border-[#D8CFC1] hover:border-[#C9BEAD] focus:border-[#B3261E]' ?>" />

    <?php if ($hasError): ?>

        <p class="text-xs font-medium leading-5 text-[#C0392B]">
            <?= e(error($model)) ?>
        </p>

    <?php endif; ?>

</div>
