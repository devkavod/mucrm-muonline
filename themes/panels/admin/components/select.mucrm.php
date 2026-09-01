<div class="mb-5">
    <label for="<?= e($model) ?>" class="block text-black text-xs font-semibold mb-2">
        <?= e($label) ?>
    </label>

    <select name="<?= e($model) ?>" id="<?= e($model) ?>" autocomplete="off" 
            class="w-full bg-white text-black border border-[#e5e5e5] rounded-md py-2.5 px-4 transition-all duration-200
                   placeholder:text-gray-500 outline-none
                   focus:outline-none text-sm focus:border-black focus:ring-1 focus:ring-black">
        <option value="" disabled selected><?= e($placeholder) ?></option>
        
        <?php foreach ($options as $key => $val): ?>
            <option value="<?= e($key) ?>" <?= e(old($model, $value ?? '') == $key ? 'selected' : '') ?>>
                <?= e($val) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <span class="text-xs text-red-500"><?= e(error($model)) ?></span>
</div>