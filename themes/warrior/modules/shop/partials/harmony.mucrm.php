
<div class="my-4 border border-[#E4DDD2] bg-[#FFFFFF] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#E4DDD2] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#B3261E]">
            Adicional de Harmony
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#7C7268]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#3B332C]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full min-w-0 cursor-pointer border border-[#D8CFC1] bg-[#FFFFFF] px-3 text-sm text-[#3B332C] outline-none transition-colors hover:border-[#B3261E] focus:border-[#B3261E]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option
                    value="<?= e($opt['value']) ?>"
                    class="bg-[#FFFFFF] text-[#3B332C]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
