
<?php
$excellent_labels = $itemOptions['excellent'] ?? [];
?>

<?php if ($subCategory->luck || $subCategory->skill): ?>

    <div class="my-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4">

        <div class="mb-4 border-b border-white/10 pb-3">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                Opções adicionais
            </h3>

            <p class="mt-1 text-xs leading-5 text-[#969398]">
                Personalize seu item com os atributos disponíveis.
            </p>

        </div>

        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">

            <?php if ($subCategory->luck): ?>

                <div class="group flex min-h-12 items-center gap-3 rounded-md border border-white/10 bg-[#202125] px-3 py-3 transition-colors hover:border-[#806348] hover:bg-[#29241F] focus-within:border-[#C49B6B]">

                    <input
                        id="luck"
                        type="checkbox"
                        name="luck"
                        value="1"
                        @change="toggleLuck($event)"
                        class="peer size-4 shrink-0 cursor-pointer accent-[#C49B6B] focus:ring-2 focus:ring-[#C49B6B]/30 focus:ring-offset-0" />

                    <label
                        for="luck"
                        class="flex min-w-0 flex-1 cursor-pointer select-none flex-col gap-1">

                        <span class="text-xs font-semibold text-[#E0DAD4] transition-colors group-hover:text-[#E8C294] peer-checked:text-[#E8C294]">
                            Luck
                        </span>

                        <span class="text-xs leading-5 text-[#969398]">
                            Jewel of Soul +25% / Critical +5%
                        </span>

                    </label>

                </div>

            <?php endif; ?>

            <?php if ($subCategory->skill): ?>

                <div class="group flex min-h-12 items-center gap-3 rounded-md border border-white/10 bg-[#202125] px-3 py-3 transition-colors hover:border-[#806348] hover:bg-[#29241F] focus-within:border-[#C49B6B]">

                    <input
                        id="skill"
                        type="checkbox"
                        name="skill"
                        value="1"
                        @change="toggleLuck($event)"
                        class="peer size-4 shrink-0 cursor-pointer accent-[#C49B6B] focus:ring-2 focus:ring-[#C49B6B]/30 focus:ring-offset-0" />

                    <label
                        for="skill"
                        class="flex min-w-0 flex-1 cursor-pointer select-none items-center text-xs font-semibold text-[#E0DAD4] transition-colors group-hover:text-[#E8C294] peer-checked:text-[#E8C294]">

                        Weapon Skill

                    </label>

                </div>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>

<?php if ($subCategory->excellent_count > 0 && !empty($excellent_labels)): ?>

    <div class="my-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4">

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-white/10 pb-3">

            <div>

                <h3 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                    Opções Excellent
                </h3>

                <p class="mt-1 text-xs leading-5 text-[#969398]">
                    Escolha os atributos especiais para seu equipamento.
                </p>

            </div>

            <span class="shrink-0 rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#D6AF80]">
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
