
<div class="my-4 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 sm:p-4">

    <div class="mb-4 border-b border-[var(--ml-line)] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
            Adicional de Harmony
        </h3>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#d7d2c8]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full min-w-0 cursor-pointer border border-[var(--ml-line)] bg-[var(--ml-surface)] px-3 text-sm text-[#d7d2c8] outline-none transition-colors hover:border-[var(--ml-accent)] focus:border-[var(--ml-accent)]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option
                    value="<?= e($opt['value']) ?>"
                    class="bg-[var(--ml-surface)] text-[#d7d2c8]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
