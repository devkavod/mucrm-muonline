
<div class="my-4 border border-[#361e4c] bg-[#1a0e25] p-3 sm:p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-[#361e4c] pb-3">

        <div class="min-w-0">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#873BEF]">
                Socket System
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#9C82B2]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 border border-[#4e2676] bg-[#200B39] px-3 py-1.5 text-xs font-semibold text-[#873BEF]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 border border-[#4e2676] bg-[#200B39] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[#873BEF]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 border border-[#361e4c] bg-[#241432] p-2 transition-colors hover:border-[#873BEF] focus-within:border-[#873BEF]">

                <div class="flex size-10 shrink-0 items-center justify-center border border-[#4e2676] bg-[#200B39]">

                    <span class="text-xs font-bold tabular-nums text-[#873BEF]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[#9C82B2]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer border border-[#412658] bg-[#20112D] px-3 text-xs font-medium text-[#D5C3E6] outline-none transition-colors hover:border-[#4e2676] focus:border-[#873BEF]">

                        <option value="255" class="bg-[#20112D] text-[#9C82B2]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[#1a0e25] text-[#873BEF]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[#1a0e25] text-[#D5C3E6]">

                                        <?= e($desc) ?>

                                    </option>

                                <?php endforeach; ?>

                            </optgroup>

                        <?php endforeach; ?>

                    </select>

                </div>

            </div>

        <?php endfor; ?>

    </div>

</div>
