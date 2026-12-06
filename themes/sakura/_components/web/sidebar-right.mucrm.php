<div class="sk-side w-full min-w-0 text-[#313636]">

    <!-- Jogadores online por servidor -->
    <section>

        <h2 class="mb-5 text-base font-bold uppercase text-[#6E7576]">
            Jogadores online
        </h2>

        <div class="space-y-1">

            <?php foreach (get_accounts_online() as $server => $total): ?>

                <div class="flex min-h-8 items-center justify-between gap-3 bg-[#EFF3F3] px-2 py-2">

                    <span class="min-w-0 truncate text-xs text-[#313636]" title="<?= e($server) ?>">
                        <?= e($server) ?>
                    </span>

                    <span class="shrink-0 text-xs font-bold text-[#2E8B57]">
                        <?= e($total) ?>
                    </span>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

    <div
        x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)"
        x-init="start()"
        class="space-y-4">

        <section class="border border-[#DAE1E2] bg-[#FFFFFF] p-3">

            <div class="mb-5 flex items-center justify-between gap-3">

                <h2 class="text-base font-bold uppercase text-[#6E7576]">
                    Eventos diários
                </h2>

                <span class="text-xs font-semibold text-[#34989D]">
                    Hoje
                </span>

            </div>

            <div class="space-y-1">

                <template x-for="event in dailyList" :key="event.name">

                    <div class="flex min-h-10 items-center justify-between gap-3 bg-[#EFF3F3] px-2 py-2">

                        <span
                            x-text="event.name"
                            class="min-w-0 truncate text-xs text-[#313636]">
                        </span>

                        <span
                            x-text="event.countdown"
                            class="shrink-0 text-xs font-bold tabular-nums"
                            :class="event.diff <= 60 ? 'text-[#CF3055]' : 'text-[#202525]'">
                        </span>

                    </div>

                </template>

                <p x-show="dailyList.length === 0"
                    class="bg-[#EFF3F3] px-3 py-4 text-center text-xs text-[#7D8485]">
                    Nenhum evento diário configurado.
                </p>

            </div>

        </section>

        <section class="border border-[#DAE1E2] bg-[#FFFFFF] p-3">

            <h2 class="mb-5 text-base font-bold uppercase text-[#6E7576]">
                Eventos semanais
            </h2>

            <div class="space-y-1">

                <template x-for="event in weeklyList" :key="event.name">

                    <div class="flex min-h-12 items-center justify-between gap-3 bg-[#EFF3F3] px-2 py-2">

                        <div class="min-w-0 flex-1">

                            <p
                                x-text="event.name"
                                class="truncate text-xs font-semibold text-[#313636]">
                            </p>

                            <p
                                x-text="event.dayName"
                                class="mt-1 text-xs text-[#7D8485]">
                            </p>

                        </div>

                        <span
                            x-text="event.countdown"
                            class="shrink-0 text-xs font-bold tabular-nums"
                            :class="event.diff <= 60 ? 'text-[#CF3055]' : 'text-[#202525]'">
                        </span>

                    </div>

                </template>

                <p x-show="weeklyList.length === 0"
                    class="bg-[#EFF3F3] px-3 py-4 text-center text-xs text-[#7D8485]">
                    Nenhum evento semanal configurado.
                </p>

            </div>

        </section>

    </div>


</div>
