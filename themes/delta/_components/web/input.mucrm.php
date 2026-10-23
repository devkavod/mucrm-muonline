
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
        class="block text-xs font-semibold uppercase tracking-wide text-[#9D9D9D]">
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
        class="h-11 w-full min-w-0 rounded-none border bg-[#2A2929] px-3 text-sm text-white outline-none transition-colors placeholder:text-[#737376] <?= $hasError
            ? 'border-[#CE583A] focus:border-[#F65151]'
            : 'border-[#3E3E3E] hover:border-[#555555] focus:border-[#0D74BC]' ?>" />

    <?php if ($hasError): ?>

        <p class="text-xs font-medium leading-5 text-[#F65151]">
            <?= e(error($model)) ?>
        </p>

    <?php endif; ?>

</div>
