<?php
/* Jogadores online: resumo por servidor, busca por nome e filtro por servidor (Alpine, sem recarregar). */
$players = array_values((array) ($players_online ?? []));
$json    = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;
$servers = [];

foreach ($players as $player) {
    $server           = (string) ($player->servername ?? '');
    $servers[$server] = ($servers[$server] ?? 0) + 1;
}

ksort($servers);

$cols = 'grid grid-cols-[minmax(0,1fr)_64px_72px] items-center gap-3 md:grid-cols-[minmax(0,1.4fr)_64px_minmax(0,1fr)_minmax(0,1fr)_88px]';
$pill = 'inline-flex h-8 items-center gap-2 rounded-sm border border-zinc-800 bg-zinc-900 px-3 text-xs font-semibold text-zinc-300 transition-colors hover:text-white aria-pressed:border-brand-400 aria-pressed:bg-brand-500/15 aria-pressed:text-brand-300';
?>
<section class="rounded-sm border border-zinc-800/60 bg-zinc-950" x-data="{ search: '', server: 'all' }">
    <div class="flex min-h-[60px] items-center justify-between gap-3 border-b border-zinc-800/60 px-6">
        <?= view('_components.web.title', ['title' => 'Jogadores Online']) ?>
        <span class="flex shrink-0 items-center gap-2 rounded-sm bg-brand-500/15 px-3 py-1.5 text-xs font-bold text-brand-300 ring-1 ring-brand-400/30">
            <span class="h-2 w-2 animate-pulse rounded-full bg-brand-400"></span>
            <?= e(count($players)) ?> online
        </span>
    </div>

    <?php if ($players): ?>
        <div class="flex flex-col gap-3 border-b border-zinc-800/60 px-5 py-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="server = 'all'" class="<?= e($pill) ?>" :aria-pressed="server === 'all'">
                    Todos <span class="text-zinc-500"><?= e(count($players)) ?></span>
                </button>
                <?php foreach ($servers as $name => $total): ?>
                    <button type="button" @click="server = <?= e(json_encode((string) $name, $json)) ?>" class="<?= e($pill) ?>" :aria-pressed="server === <?= e(json_encode((string) $name, $json)) ?>">
                        <?= e($name !== '' ? $name : 'Servidor') ?> <span class="text-zinc-500"><?= e($total) ?></span>
                    </button>
                <?php endforeach; ?>
            </div>

            <label class="flex h-9 items-center gap-2 rounded-sm border border-zinc-800 bg-zinc-900 px-3 text-zinc-500 transition-colors focus-within:border-brand-500 md:w-64">
                <i data-lucide="search" class="h-4 w-4 shrink-0"></i>
                <input type="search" x-model="search" placeholder="Buscar personagem" class="min-w-0 flex-1 bg-transparent text-sm text-white outline-none placeholder:text-zinc-500" />
            </label>
        </div>

        <div class="p-3">
            <div class="<?= e($cols) ?> px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-zinc-500">
                <span>Personagem</span>
                <span class="text-center">Level</span>
                <span class="max-md:hidden">Mapa</span>
                <span class="max-md:hidden">Guild</span>
                <span class="text-right">Conta</span>
            </div>

            <ol class="flex flex-col gap-1">
                <?php foreach ($players as $player): ?>
                    <?php
                    $isVip = (int) ($player->vip ?? 0) > 0;
                    $map   = config('map.' . $player->mapnumber . '.name');
                    ?>
                    <li x-show="(server === 'all' || server === <?= e(json_encode((string) ($player->servername ?? ''), $json)) ?>) && <?= e(json_encode(mb_strtolower((string) $player->name), $json)) ?>.includes(search.trim().toLowerCase())"
                        class="<?= e($cols) ?> rounded-sm border border-zinc-800/60 bg-zinc-900/60 px-3 py-2.5 transition-colors hover:bg-zinc-900">
                        <span class="min-w-0">
                            <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $player->name])) ?>" class="block truncate text-sm font-semibold text-white transition-colors hover:text-brand-400"><?= e($player->name) ?></a>
                            <span class="block truncate text-xs text-zinc-500">
                                <?= e(config('character.classes.' . $player->class . '.name') ?: 'Personagem') ?>
                                <?php if (!empty($player->servername)): ?> · <?= e($player->servername) ?><?php endif; ?>
                            </span>
                        </span>

                        <span class="text-center text-sm font-bold tabular-nums text-zinc-200"><?= e($player->level) ?></span>

                        <span class="min-w-0 max-md:hidden">
                            <span class="block truncate text-sm text-zinc-300"><?= e($map ?: 'Mapa ' . $player->mapnumber) ?></span>
                            <span class="block text-xs tabular-nums text-zinc-500"><?= e($player->mapx) ?> x <?= e($player->mapy) ?></span>
                        </span>

                        <span class="min-w-0 max-md:hidden">
                            <?php if (!empty($player->guild)): ?>
                                <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $player->guild])) ?>" class="flex min-w-0 items-center gap-2 text-sm text-zinc-300 transition-colors hover:text-brand-400">
                                    <?php if (!empty($player->mark)): ?><span class="shrink-0"><?= mark((string) $player->mark, 16) ?></span><?php endif; ?>
                                    <span class="truncate"><?= e($player->guild) ?></span>
                                </a>
                            <?php else: ?>
                                <span class="text-sm text-zinc-600">—</span>
                            <?php endif; ?>
                        </span>

                        <span class="text-right">
                            <span class="inline-block rounded-sm px-2 py-0.5 text-[11px] font-semibold uppercase <?= $isVip ? 'bg-bronze-400/15 text-bronze-200 ring-1 ring-bronze-300/30' : 'bg-zinc-800 text-zinc-400' ?>"><?= e(config('app.vip.types.' . (int) ($player->vip ?? 0)) ?: ($isVip ? 'VIP' : 'Free')) ?></span>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ol>

            <p x-show="search !== '' || server !== 'all'" x-cloak class="px-3 pt-3 text-center text-xs text-zinc-500">
                Mostrando resultados filtrados.
                <button type="button" @click="search = ''; server = 'all'" class="font-medium text-bronze-300 underline underline-offset-4 transition-colors hover:text-white">Limpar filtros</button>
            </p>
        </div>
    <?php else: ?>
        <div class="flex flex-col items-center gap-3 px-6 py-20 text-center">
            <i data-lucide="users" class="h-10 w-10 text-zinc-700"></i>
            <p class="text-sm text-zinc-500">Nenhum jogador online no momento.</p>
        </div>
    <?php endif; ?>
</section>
