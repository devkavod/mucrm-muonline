<?php
/*
 * HomeRankings.vue — "Hall da fama": quadros de ranking em carrossel (2 por página no desktop) + equipe do jogo.
 * Dados: plug('hall_fame::home@rankings') (config rankings.home_stats) e get_staffs().
 */
require_once base_path('themes/muvoke/_helpers.php');

$show   = (bool) config('rankings.home_stats.enable');
$boards = $show ? muvoke_boards(plug('hall_fame::home@rankings')) : [];

try {
    $staff = function_exists('get_staffs') ? (array) get_staffs() : [];
} catch (\Throwable) {
    $staff = [];
}

$offline = static fn(array $member): bool => strtolower((string) ($member['status'] ?? '')) === 'offline';
$onlineStaff = count(array_filter($staff, static fn($member) => !$offline($member)));
?>
<?php if ($boards || $staff): ?>
    <section id="rankings" class="scroll-mt-32 px-4 py-14 sm:px-6">
        <div class="mx-auto max-w-[1400px]">
            <?= view('_components.web.section-title', [
                'title'    => 'Hall da',
                'gold'     => 'fama',
                'subtitle' => 'Os jogadores e guilds que dominam o servidor neste momento.',
                'extra'    => '<div class="mt-6 flex justify-center"><a href="' . e(to('rankings')) . '" class="btn-ghost btn-sm">Ranking completo</a></div>',
            ]) ?>

            <div class="grid items-start gap-5 <?= $boards && $staff ? 'lg:grid-cols-[minmax(0,1fr)_320px]' : '' ?>">
                <?php if ($boards): ?>
                    <div class="min-w-0" x-data="muvokeCarousel(<?= e(count($boards)) ?>)">
                        <div class="overflow-hidden">
                            <div class="-mx-2.5 flex transition-transform duration-500 ease-out" :style="`transform: translateX(-${index * 100}%)`">
                                <?php foreach ($boards as $board): ?>
                                    <div class="w-full shrink-0 px-2.5 md:w-1/2">
                                        <article class="card flex h-full flex-col overflow-hidden">
                                            <div class="card-head py-3.5">
                                                <h3 class="card-title"><?= e($board['title']) ?></h3>
                                                <span class="chip">Top <?= e(count($board['list'])) ?></span>
                                            </div>

                                            <?php if ($board['list']): ?>
                                                <ol class="flex-1 divide-y divide-zinc-800/70">
                                                    <?php foreach ($board['list'] as $position => $rank): ?>
                                                        <?= view('_components.web.home.rank-row', ['rank' => $rank, 'position' => $position + 1]) ?>
                                                    <?php endforeach; ?>
                                                </ol>
                                            <?php else: ?>
                                                <p class="flex-1 px-5 py-10 text-center text-sm text-zinc-500">Sem pontuação registrada ainda.</p>
                                            <?php endif; ?>
                                        </article>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div x-show="pages > 1" x-cloak class="mt-5 flex items-center justify-center gap-4">
                            <button type="button" aria-label="Anterior" @click="prev()" :disabled="index === 0"
                                class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-800 bg-black/40 text-zinc-300 transition-colors hover:border-blue-500/60 hover:text-white disabled:opacity-30">
                                <i data-lucide="chevron-left" class="h-[18px] w-[18px]"></i>
                            </button>
                            <div class="flex items-center gap-2">
                                <template x-for="page in pages" :key="page">
                                    <button type="button" :aria-label="`Página ${page}`" @click="go(page - 1)"
                                        :class="page - 1 === index ? 'w-7 bg-gradient-to-r from-[#ffc24a] to-[#e2481a]' : 'w-2 bg-zinc-700 hover:bg-zinc-500'"
                                        class="h-2 rounded-full transition-all"></button>
                                </template>
                            </div>
                            <button type="button" aria-label="Próximo" @click="next()" :disabled="index >= pages - 1"
                                class="flex h-9 w-9 items-center justify-center rounded-full border border-zinc-800 bg-black/40 text-zinc-300 transition-colors hover:border-blue-500/60 hover:text-white disabled:opacity-30">
                                <i data-lucide="chevron-right" class="h-[18px] w-[18px]"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($staff): ?>
                    <aside class="card overflow-hidden">
                        <div class="card-head py-3.5">
                            <h3 class="card-title">Equipe do jogo</h3>
                            <span class="chip-ok"><?= e($onlineStaff) ?> online</span>
                        </div>
                        <ul class="divide-y divide-zinc-800/70">
                            <?php foreach ($staff as $member): ?>
                                <li class="flex items-center justify-between gap-3 px-5 py-3">
                                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $member['name']])) ?>" class="truncate text-sm font-semibold text-zinc-100 hover:text-blue-300"><?= e($member['name']) ?></a>
                                    <span class="<?= $offline($member) ? 'chip' : 'chip-ok' ?>">
                                        <span class="h-1.5 w-1.5 rounded-full <?= $offline($member) ? 'bg-zinc-600' : 'bg-emerald-400' ?>"></span>
                                        <span class="capitalize"><?= e($member['status']) ?></span>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </aside>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
