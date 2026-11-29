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
        class="block text-[10px] font-bold uppercase tracking-[0.14em] text-[var(--ml-mute)]">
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
        class="ml-input font-body text-sm <?= $hasError
            ? '!border-[var(--ml-danger)] focus:!border-[#F65151]'
            : '' ?>" />

    <?php if ($hasError): ?>

        <p class="text-xs font-medium leading-5 text-[#F65151]">
            <?= e(error($model)) ?>
        </p>

    <?php endif; ?>

</div>
