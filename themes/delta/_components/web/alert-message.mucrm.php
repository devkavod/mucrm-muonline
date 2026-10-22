
<?php if ($flash = flash_message()): ?>

    <?php if ($flash['type'] === 'warning'): ?>

        <div role="alert"
            class="mb-4 rounded-md border border-amber-500/25 bg-amber-500/[0.07] px-4 py-3.5">

            <p class="mb-1 text-xs font-bold uppercase tracking-wide text-amber-400">
                Atenção
            </p>

            <p class="text-sm leading-6 text-amber-100/80">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'error'): ?>

        <div role="alert"
            class="mb-4 rounded-md border border-red-500/25 bg-red-500/[0.07] px-4 py-3.5">

            <p class="mb-1 text-xs font-bold uppercase tracking-wide text-red-400">
                Ocorreu um erro
            </p>

            <p class="text-sm leading-6 text-red-100/80">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php elseif ($flash['type'] === 'success'): ?>

        <div role="status"
            class="mb-4 rounded-md border border-emerald-500/25 bg-emerald-500/[0.07] px-4 py-3.5">

            <p class="mb-1 text-xs font-bold uppercase tracking-wide text-emerald-400">
                Sucesso
            </p>

            <p class="text-sm leading-6 text-emerald-100/80">
                <?= e($flash['message']) ?>
            </p>

        </div>

    <?php endif; ?>

<?php endif; ?>
