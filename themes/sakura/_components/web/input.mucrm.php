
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
        class="block text-xs font-semibold uppercase tracking-wide text-[#6E7576]">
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
        class="h-11 w-full min-w-0 rounded-none border bg-[#F0F4F5] px-3 text-sm text-[#202525] outline-none transition-colors placeholder:text-[#8C9394] <?= $hasError
            ? 'border-[#D14B66] focus:border-[#E25774]'
            : 'border-[#C8D0D1] hover:border-[#B5C0C1] focus:border-[#34989D]' ?>" />

    <?php if ($hasError): ?>

        <p class="text-xs font-medium leading-5 text-[#D14B66]">
            <?= e(error($model)) ?>
        </p>

    <?php endif; ?>

</div>
