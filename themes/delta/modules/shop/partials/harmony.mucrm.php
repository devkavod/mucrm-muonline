
<div class="my-4 border border-[#3C3C39] bg-[#171717] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#3C3C39] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
            Adicional de Harmony
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#C5C6BE]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full min-w-0 cursor-pointer border border-[#3E3E3E] bg-[#252424] px-3 text-sm text-[#C5C6BE] outline-none transition-colors hover:border-[#0D74BC] focus:border-[#0D74BC]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option
                    value="<?= e($opt['value']) ?>"
                    class="bg-[#252424] text-[#C5C6BE]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
