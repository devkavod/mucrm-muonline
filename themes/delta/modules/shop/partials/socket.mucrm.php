
<div class="my-4 rounded-lg border border-white/10 bg-[#1C1D21] p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-white/10 pb-3">

        <div>

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#C49B6B]">
                Socket System
            </h3>

            <p class="mt-1 text-xs leading-5 text-[#969398]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 rounded-md border border-[#71583C] bg-[#29241F] px-3 py-1.5 text-xs font-semibold text-[#D6AF80]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 rounded-md border border-[#71583C] bg-[#29241F] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[#D6AF80]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 rounded-md border border-white/10 bg-[#202125] p-2 transition-colors hover:border-[#806348] focus-within:border-[#C49B6B]">

                <div class="flex size-10 shrink-0 items-center justify-center rounded-md border border-[#71583C] bg-[#29241F]">

                    <span class="text-xs font-bold tabular-nums text-[#D6AF80]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[#A7A0A0]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer rounded-md border border-white/10 bg-[#151619] px-3 text-xs font-medium text-[#DDD8D3] outline-none transition-colors hover:border-[#806348] focus:border-[#C49B6B]">

                        <option value="255" class="bg-[#151619] text-[#969398]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[#1C1D21] text-[#C49B6B]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[#1C1D21] text-[#EDEAE6]">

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
