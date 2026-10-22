
<div class="my-4 border border-[#3C3C39] bg-[#171717] p-3 sm:p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-[#3C3C39] pb-3">

        <div class="min-w-0">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[#BAD8ED]">
                Socket System
            </h3>

            <p class="mt-2 text-xs leading-5 text-[#9D9D9D]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 border border-[#244B65] bg-[#092F4A] px-3 py-1.5 text-xs font-semibold text-[#BAD8ED]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 border border-[#244B65] bg-[#102432] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[#BAD8ED]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 border border-[#3C3C39] bg-[#201F1F] p-2 transition-colors hover:border-[#0D74BC] focus-within:border-[#0D74BC]">

                <div class="flex size-10 shrink-0 items-center justify-center border border-[#244B65] bg-[#092F4A]">

                    <span class="text-xs font-bold tabular-nums text-[#BAD8ED]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[#9D9D9D]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer border border-[#3E3E3E] bg-[#101010] px-3 text-xs font-medium text-[#C5C6BE] outline-none transition-colors hover:border-[#555555] focus:border-[#0D74BC]">

                        <option value="255" class="bg-[#101010] text-[#9D9D9D]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[#171717] text-[#BAD8ED]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[#171717] text-[#C5C6BE]">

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
