
<div class="my-4 border border-[#1a1a1a] bg-[#0d0d0d] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#1a1a1a] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
            Item 380
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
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
