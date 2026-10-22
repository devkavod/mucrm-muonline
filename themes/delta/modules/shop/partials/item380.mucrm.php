
<div class="my-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4">

    <div class="mb-4 border-b border-white/10 pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
            Item 380
        </h3>

        <p class="mt-1 text-xs leading-5 text-[#969398]">
            Ative os atributos especiais de nível 380 para este equipamento.
        </p>

    </div>

    <div class="grid grid-cols-1 gap-2">

        <?= view('shop._components.shop.option-check-no-event', [
            'name' => 'item_380',
            'label' => 'Ativar Item 380'
        ]) ?>

    </div>

</div>
