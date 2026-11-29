
<?php if ($flash = flash_message()): ?>

    <?php if ($flash['type'] === 'warning'): ?>

        <div role="alert"
            class="mb-4 border border-[#E8C979] bg-[#FFF8E8] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#A8741A]">
                Atenção
            </p>

            <p class="text-xs leading-5 text-[#6E5414]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'error'): ?>

        <div role="alert"
            class="mb-4 border border-[#EBB8B0] bg-[#FDEFEC] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#CE583A]">
                Ocorreu um erro
            </p>

            <p class="text-xs leading-5 text-[#7E1D15]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'success'): ?>

        <div role="status"
            class="mb-4 border border-[#A9D8B5] bg-[#EEF8F1] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#2E8B47]">
                Sucesso
            </p>

            <p class="text-xs leading-5 text-[#1F6B35]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php endif; ?>

<?php endif; ?>
