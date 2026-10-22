
<div class="my-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4">

    <div class="mb-4 border-b border-white/10 pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
            Adicional de Harmony
        </h3>

        <p class="mt-1 text-xs leading-5 text-[#969398]">
            Selecione o atributo Harmony que deseja adicionar ao equipamento.
        </p>

    </div>

    <div>

        <label for="harmony"
            class="mb-2 block text-xs font-semibold text-[#C9C4BE]">
            Atributo Harmony
        </label>

        <select
            name="harmony"
            id="harmony"
            class="h-11 w-full cursor-pointer rounded-md border border-white/10 bg-[#25262A] px-3 text-sm text-[#DDD8D3] outline-none transition-colors hover:border-[#806348] focus:border-[#C49B6B]">

            <option value="0">
                Nenhum (Item Limpo)
            </option>

            <?php foreach ($itemOptions['harmony_options'] as $opt): ?>

                <option value="<?= e($opt['value']) ?>"
                    class="bg-[#25262A] text-[#DDD8D3]">

                    <?= e($opt['label']) ?>

                </option>

            <?php endforeach; ?>

        </select>

    </div>

</div>
