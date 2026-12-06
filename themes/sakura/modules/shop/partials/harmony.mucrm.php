
<div class="my-4 border border-[#D7DEDF] bg-[#FFFFFF] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#D7DEDF] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
            Adicional de Harmony
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#6E7576]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#313636]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full min-w-0 cursor-pointer border border-[#C8D0D1] bg-[#FFFFFF] px-3 text-sm text-[#313636] outline-none transition-colors hover:border-[#34989D] focus:border-[#34989D]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option
                    value="<?= e($opt['value']) ?>"
                    class="bg-[#FFFFFF] text-[#313636]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
