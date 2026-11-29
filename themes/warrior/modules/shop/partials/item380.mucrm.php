
<div class="my-4 border border-[#E4DDD2] bg-[#FFFFFF] p-3 sm:p-4">

    <div class="mb-4 border-b border-[#E4DDD2] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[#B3261E]">
            Item 380
        </h3>

        <p class="mt-2 text-xs leading-5 text-[#7C7268]">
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
