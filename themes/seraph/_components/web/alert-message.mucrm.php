
<?php if ($flash = flash_message()): ?>

    <?php if ($flash['type'] === 'warning'): ?>

        <div role="alert"
            class="mb-4 border border-[#6B5A1F] bg-[#2A2410] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#F5C542]">
                Atenção
            </p>

            <p class="text-xs leading-5 text-[#F2D27A]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'error'): ?>

        <div role="alert"
            class="mb-4 border border-[#1E5F78] bg-[#0E2A36] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#CE583A]">
                Ocorreu um erro
            </p>

            <p class="text-xs leading-5 text-[#7FE3F7]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'success'): ?>

        <div role="status"
            class="mb-4 border border-[#1F5A33] bg-[#0E2318] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#4CD07A]">
                Sucesso
            </p>

            <p class="text-xs leading-5 text-[#7CE3A0]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php endif; ?>

<?php endif; ?>
