
<div class="my-4 border border-[#1a1a1a] bg-[#0d0d0d] p-3 sm:p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-[#1a1a1a] pb-3">

        <div class="min-w-0">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#4EA4A5]">
                Socket System
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#9A9A9A]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 text-xs font-bold text-[#4EA4A5]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 border border-[#191919] bg-[#111111] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[#4EA4A5]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 border border-[#1a1a1a] bg-[#121212] p-2 transition-colors hover:border-[#4EA4A5] focus-within:border-[#4EA4A5]">

                <div class="flex size-10 shrink-0 items-center justify-center border border-[#191919] bg-[#111111]">

                    <span class="text-xs font-bold tabular-nums text-[#4EA4A5]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[#9A9A9A]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer border border-[#202020] bg-[#101010] px-3 text-xs font-medium text-[#D4D4D4] outline-none transition-colors hover:border-[#191919] focus:border-[#4EA4A5]">

                        <option value="255" class="bg-[#101010] text-[#9A9A9A]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[#0d0d0d] text-[#4EA4A5]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[#0d0d0d] text-[#D4D4D4]">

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
