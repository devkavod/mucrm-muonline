
<?php
$excellent_labels = $itemOptions['excellent'] ?? [];
?>

<?php if ($subCategory->luck || $subCategory->skill): ?>

    <div class="my-4 border border-[#1a1a1a] bg-[#0d0d0d] p-3 sm:p-4">

        <div class="mb-4 border-b border-[#1a1a1a] pb-3">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                Opções adicionais
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Personalize seu item com os atributos disponíveis.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

            <?php if ($subCategory->luck): ?>

                <div class="group flex min-h-12 items-center gap-3 border border-[#1a1a1a] bg-[#121212] px-3 py-3 transition-colors hover:border-[#4EA4A5] hover:bg-[#0d0d0d] focus-within:border-[#4EA4A5]">

                    <input
                        id="luck"
                        type="checkbox"
                        name="luck"
                        value="1"
                        @change="toggleLuck($event)"
                        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#191919] bg-[#101010] accent-[#4EA4A5] focus:ring-2 focus:ring-[#4EA4A5]/30 focus:ring-offset-0" />

                    <label
                        for="luck"
                        class="flex min-w-0 flex-1 cursor-pointer select-none flex-col gap-1">

                        <span class="text-xs font-semibold text-[#D4D4D4] transition-colors group-hover:text-[#EFEFEF] peer-checked:text-[#4EA4A5]">
                            Luck
                        </span>

                        <span class="text-xs leading-5 text-[#9A9A9A]">
                            Jewel of Soul +25% / Critical +5%
                        </span>

                    </label>

                </div>

            <?php endif; ?>

            <?php if ($subCategory->skill): ?>

                <div class="group flex min-h-12 items-center gap-3 border border-[#1a1a1a] bg-[#121212] px-3 py-3 transition-colors hover:border-[#4EA4A5] hover:bg-[#0d0d0d] focus-within:border-[#4EA4A5]">

                    <input
                        id="skill"
                        type="checkbox"
                        name="skill"
                        value="1"
                        @change="toggleLuck($event)"
                        class="peer size-4 shrink-0 cursor-pointer rounded-none border border-[#191919] bg-[#101010] accent-[#4EA4A5] focus:ring-2 focus:ring-[#4EA4A5]/30 focus:ring-offset-0" />

                    <label
                        for="skill"
                        class="flex min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#D4D4D4] transition-colors group-hover:text-[#EFEFEF] peer-checked:text-[#4EA4A5]">

                        Weapon Skill

                    </label>

                </div>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>

<?php if ($subCategory->excellent_count > 0 && !empty($excellent_labels)): ?>

    <div class="my-4 border border-[#1a1a1a] bg-[#0d0d0d] p-3 sm:p-4">

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-[#1a1a1a] pb-3">

            <div class="min-w-0">

                <h3 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                    Opções Excellent
                </h3>

                <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                    Escolha os atributos especiais para seu equipamento.
                </p>

            </div>

            <span class="shrink-0 text-xs font-bold text-[#4EA4A5]">
                Limite: <?= e($subCategory->excellent_count) ?>
            </span>

        </div>

        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

            <?php foreach ($excellent_labels as $optionKey => $label): ?>

                <?php
                $optionNumber = (int) str_replace('option_', '', $optionKey);
                ?>

                <?= view('shop._components.shop.option-check', [
                    'name' => 'excellent_' . $optionNumber,
                    'label' => $label
                ]) ?>

            <?php endforeach; ?>

        </div>

    </div>

<?php endif; ?>
