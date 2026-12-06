
<div class="my-4 border border-[#263244] bg-[#121821] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#263244] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
            Adicional de Harmony
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#C9D3E0]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full min-w-0 cursor-pointer border border-[#2E3B50] bg-[#121821] px-3 text-sm text-[#C9D3E0] outline-none transition-colors hover:border-[#38D3F2] focus:border-[#38D3F2]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option
                    value="<?= e($opt['value']) ?>"
                    class="bg-[#121821] text-[#C9D3E0]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
