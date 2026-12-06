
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
        class="block text-xs font-semibold uppercase tracking-wide text-[#9A9A9A]">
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
        class="h-11 w-full min-w-0 rounded-none border bg-[#080808] px-3 text-sm text-[#EFEFEF] outline-none transition-colors placeholder:text-[#8c8c8c] <?= $hasError
            ? 'border-[#CE583A] focus:border-[#F65151]'
            : 'border-[#202020] hover:border-[#191919] focus:border-[#4EA4A5]' ?>" />

    <?php if ($hasError): ?>

        <p class="text-xs font-medium leading-5 text-[#FF6B6B]">
            <?= e(error($model)) ?>
        </p>

    <?php endif; ?>

</div>
