
<?php if ($flash = flash_message()): ?>

    <?php if ($flash['type'] === 'warning'): ?>

        <div role="alert"
            class="mb-4 border border-[#E18097] bg-[#F1F6F6] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#CF3055]">
                Atenção
            </p>

            <p class="text-xs leading-5 text-[#CF3055]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'error'): ?>

        <div role="alert"
            class="mb-4 border border-[#B5E4E6] bg-[#EFF9FA] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#D14B66]">
                Ocorreu um erro
            </p>

            <p class="text-xs leading-5 text-[#308D91]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'success'): ?>

        <div role="status"
            class="mb-4 border border-[#A9D8B5] bg-[#EEF8F1] px-3 py-3">

            <p class="mb-1 text-xs font-bold uppercase text-[#2E8B57]">
                Sucesso
            </p>

            <p class="text-xs leading-5 text-[#1F6B35]">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php endif; ?>

<?php endif; ?>
