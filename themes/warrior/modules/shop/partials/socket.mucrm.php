
<div class="my-4 border border-[#E4DDD2] bg-[#FFFFFF] p-3 sm:p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-[#E4DDD2] pb-3">

        <div class="min-w-0">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#B3261E]">
                Socket System
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#7C7268]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 border border-[#EBCFC6] bg-[#FBEFE9] px-3 py-1.5 text-xs font-semibold text-[#B3261E]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 border border-[#EBCFC6] bg-[#FBEFE9] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[#B3261E]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 border border-[#E4DDD2] bg-[#F6F2EC] p-2 transition-colors hover:border-[#B3261E] focus-within:border-[#B3261E]">

                <div class="flex size-10 shrink-0 items-center justify-center border border-[#EBCFC6] bg-[#FBEFE9]">

                    <span class="text-xs font-bold tabular-nums text-[#B3261E]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[#7C7268]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer border border-[#D8CFC1] bg-[#FAF7F2] px-3 text-xs font-medium text-[#3B332C] outline-none transition-colors hover:border-[#C9BEAD] focus:border-[#B3261E]">

                        <option value="255" class="bg-[#FAF7F2] text-[#7C7268]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[#FFFFFF] text-[#B3261E]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[#FFFFFF] text-[#3B332C]">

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
