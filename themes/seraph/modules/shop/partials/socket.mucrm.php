
<div class="my-4 border border-[#263244] bg-[#121821] p-3 sm:p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-[#263244] pb-3">

        <div class="min-w-0">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#38D3F2]">
                Socket System
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#8A97AA]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 border border-[#335069] bg-[#0E2A36] px-3 py-1.5 text-xs font-semibold text-[#38D3F2]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 border border-[#335069] bg-[#0E2A36] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[#38D3F2]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 border border-[#263244] bg-[#19212D] p-2 transition-colors hover:border-[#38D3F2] focus-within:border-[#38D3F2]">

                <div class="flex size-10 shrink-0 items-center justify-center border border-[#335069] bg-[#0E2A36]">

                    <span class="text-xs font-bold tabular-nums text-[#38D3F2]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[#8A97AA]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer border border-[#2E3B50] bg-[#161D28] px-3 text-xs font-medium text-[#C9D3E0] outline-none transition-colors hover:border-[#335069] focus:border-[#38D3F2]">

                        <option value="255" class="bg-[#161D28] text-[#8A97AA]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[#121821] text-[#38D3F2]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[#121821] text-[#C9D3E0]">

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
