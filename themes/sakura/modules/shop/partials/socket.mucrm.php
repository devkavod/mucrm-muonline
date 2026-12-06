
<div class="my-4 border border-[#D7DEDF] bg-[#FFFFFF] p-3 sm:p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-[#D7DEDF] pb-3">

        <div class="min-w-0">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#34989D]">
                Socket System
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#6E7576]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-1.5 text-xs font-semibold text-[#34989D]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 border border-[#D4DCDD] bg-[#EFF4F5] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[#34989D]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 border border-[#D7DEDF] bg-[#EFF3F3] p-2 transition-colors hover:border-[#34989D] focus-within:border-[#34989D]">

                <div class="flex size-10 shrink-0 items-center justify-center border border-[#D4DCDD] bg-[#EFF4F5]">

                    <span class="text-xs font-bold tabular-nums text-[#34989D]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[#6E7576]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer border border-[#C8D0D1] bg-[#F4F8F8] px-3 text-xs font-medium text-[#313636] outline-none transition-colors hover:border-[#B5C0C1] focus:border-[#34989D]">

                        <option value="255" class="bg-[#F4F8F8] text-[#6E7576]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[#FFFFFF] text-[#34989D]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[#FFFFFF] text-[#313636]">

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
