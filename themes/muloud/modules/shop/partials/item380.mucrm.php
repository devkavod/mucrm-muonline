
<div class="my-4 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 sm:p-4">

    <div class="mb-4 border-b border-[var(--ml-line)] pb-3">

        <h3 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
            Item 380
        </h3>

        <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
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
