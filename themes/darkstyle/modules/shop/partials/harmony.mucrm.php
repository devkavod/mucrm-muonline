
<div class="my-4 border border-[#1a1a1a] bg-[#0d0d0d] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#1a1a1a] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#FFFFFF]">
            Adicional de Harmony
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#D4D4D4]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full min-w-0 cursor-pointer border border-[#202020] bg-[#0d0d0d] px-3 text-sm text-[#D4D4D4] outline-none transition-colors hover:border-[#444444] focus:border-[#444444]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option
                    value="<?= e($opt['value']) ?>"
                    class="bg-[#0d0d0d] text-[#D4D4D4]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
