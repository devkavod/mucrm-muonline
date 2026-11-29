
<div class="my-4 border border-[var(--ml-line)] bg-[var(--ml-panel-2)] p-3 sm:p-4">

    <div class="mb-4 flex flex-wrap items-start justify-between gap-3 border-b border-[var(--ml-line)] pb-3">

        <div class="min-w-0">

            <h3 class="text-xs font-bold uppercase tracking-wide text-[var(--ml-gold)]">
                Socket System
            </h3>

            <p class="mt-2 text-xs leading-5 text-[var(--ml-mute)]">
                Personalize os sockets disponíveis para este equipamento.
            </p>

        </div>

        <span class="shrink-0 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-1.5 text-xs font-semibold text-[var(--ml-gold)]">
            Máximo: <?= e((int) $itemOptions['max_sockets']) ?>
        </span>

    </div>

    <?php if (!$category->repeat_socket): ?>

        <div class="mb-4 border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)] px-3 py-2.5">

            <p class="text-xs font-medium leading-5 text-[var(--ml-gold)]">
                Não é possível repetir sockets neste equipamento.
            </p>

        </div>

    <?php endif; ?>

    <div class="grid grid-cols-1 gap-2">

        <?php for ($i = 0; $i < (int) $itemOptions['max_sockets']; $i++): ?>

            <div class="group flex min-w-0 items-center gap-3 border border-[var(--ml-line)] bg-[var(--ml-surface)] p-2 transition-colors hover:border-[var(--ml-accent)] focus-within:border-[var(--ml-accent)]">

                <div class="flex size-10 shrink-0 items-center justify-center border border-[var(--ml-wood-edge)] bg-[var(--ml-wood)]">

                    <span class="text-xs font-bold tabular-nums text-[var(--ml-gold)]">
                        <?= e($i + 1) ?>
                    </span>

                </div>

                <div class="min-w-0 flex-1">

                    <label for="socket-<?= e($i) ?>"
                        class="mb-1.5 block text-xs font-semibold text-[var(--ml-mute)]">
                        Socket <?= e($i + 1) ?>
                    </label>

                    <select
                        id="socket-<?= e($i) ?>"
                        name="sockets[]"
                        @change="changeSocket(<?= e($i) ?>, $event)"
                        class="h-10 w-full min-w-0 cursor-pointer border border-[var(--ml-line)] bg-[var(--ml-panel)] px-3 text-xs font-medium text-[#d7d2c8] outline-none transition-colors hover:border-[var(--ml-wood-edge)] focus:border-[var(--ml-accent)]">

                        <option value="255" class="bg-[var(--ml-panel)] text-[var(--ml-mute)]">
                            Slot vazio
                        </option>

                        <?php foreach ($itemOptions['socket_seeds'] as $element => $seeds): ?>

                            <optgroup
                                label="<?= e($element) ?>"
                                class="bg-[var(--ml-panel-2)] text-[var(--ml-gold)]">

                                <?php foreach ($seeds as $id => $desc): ?>

                                    <option
                                        value="<?= e($id) ?>"
                                        class="bg-[var(--ml-panel-2)] text-[#d7d2c8]">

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
