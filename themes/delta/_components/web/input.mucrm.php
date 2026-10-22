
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
        class="block text-xs font-semibold text-[#D4D0CC]">
        <?= e($label) ?>
    </label>

    <input
        type="<?= e($type) ?>"
        name="<?= e($model) ?>"
        id="<?= e($model) ?>"
        value="<?= $isPassword ? '' : e(old($model)) ?>"
        placeholder="<?= e($placeholder) ?>"
        autocomplete="<?= e($autocomplete) ?>"
        <?= $hasError ? 'aria-invalid="true"' : '' ?>
        class="h-11 w-full rounded-md border bg-[#202125] px-3.5 text-sm text-white outline-none transition-colors placeholder:text-[#77767B] focus:bg-[#25262B] <?= $hasError
            ? 'border-red-500/60 focus:border-red-400'
            : 'border-white/10 hover:border-white/20 focus:border-[#C49B6B]' ?>" />

    <?php if ($hasError): ?>
        <p class="text-xs font-medium leading-5 text-red-400">
            <?= e(error($model)) ?>
        </p>
    <?php endif; ?>

</div>
