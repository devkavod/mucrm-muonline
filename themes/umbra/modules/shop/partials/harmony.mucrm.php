
<div class="my-4 border border-[#361e4c] bg-[#1a0e25] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#361e4c] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
            Adicional de Harmony
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#D5C3E6]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full min-w-0 cursor-pointer border border-[#412658] bg-[#1a0e25] px-3 text-sm text-[#D5C3E6] outline-none transition-colors hover:border-[#873BEF] focus:border-[#873BEF]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option
                    value="<?= e($opt['value']) ?>"
                    class="bg-[#1a0e25] text-[#D5C3E6]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
