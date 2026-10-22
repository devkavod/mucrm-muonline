
<?php if ($flash = flash_message()): ?>

    <?php if ($flash['type'] === 'warning'): ?>

        <div role="alert"
            class="mb-4 border border-[#6B571F] bg-[#292414] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#FFD400]">
                Atenção
            </p>

            <p class="text-xs leading-5 text-[#D5C9A5]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'error'): ?>

        <div role="alert"
            class="mb-4 border border-[#6B3029] bg-[#291A19] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#CE583A]">
                Ocorreu um erro
            </p>

            <p class="text-xs leading-5 text-[#D9B5AF]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'success'): ?>

        <div role="status"
            class="mb-4 border border-[#285A35] bg-[#17271B] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#40B759]">
                Sucesso
            </p>

            <p class="text-xs leading-5 text-[#B2D4BA]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php endif; ?>

<?php endif; ?>
