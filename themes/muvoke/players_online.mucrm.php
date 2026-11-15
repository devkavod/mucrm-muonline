<?php
/* Players.vue — jogadores online com busca instantânea (Alpine). */
require_once base_path('themes/muvoke/_helpers.php');

$players = muvoke_rows($players_online ?? []);
$vip     = (array) config('app.vip.types', []);
$total   = count($players);

$search = static fn(object $p): string => mb_strtolower(implode(' ', [
    (string) $p->name,
    (string) $p->guild,
    muvoke_class_name($p->class),
    (string) config("map.{$p->mapnumber}.name"),
]));

$aside = '<div class="rounded-2xl border border-white/10 bg-black/55 px-7 py-4 text-center backdrop-blur-sm">'
    . '<p class="text-[11px] uppercase text-zinc-400">Online</p>'
    . '<p class="mt-1 flex items-center justify-center gap-2 font-display text-3xl font-extrabold text-white">' . e(muvoke_money($total)) . '</p>'
    . '</div>';
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Agora no jogo',
    'title'    => 'Jogadores',
    'gold'     => 'online',
    'subtitle' => 'Quem está conectado neste momento, com classe, level, mapa e guild.',
    'aside'    => $aside,
]) ?>

<section class="card overflow-hidden" x-data="{ q: '', shown: <?= e($total) ?> }"
    x-effect="shown = [...$refs.rows?.querySelectorAll('tr[data-search]') ?? []].filter(row => row.dataset.search.includes(q.trim().toLowerCase())).length">
    <div class="card-head">
        <h2 class="card-title">Lista de jogadores</h2>
        <input x-model="q" type="search" placeholder="Buscar nome, guild, classe ou mapa" class="input w-full py-2 sm:w-72" />
    </div>

    <?php if ($players): ?>
        <div class="overflow-x-auto">
            <table class="table min-w-[760px]">
                <thead>
                    <tr>
                        <th>Personagem</th>
                        <th>Classe</th>
                        <th class="text-center">Level</th>
                        <th>Localização</th>
                        <th>Guild</th>
                        <th>Conta</th>
                    </tr>
                </thead>
                <tbody x-ref="rows">
                    <?php foreach ($players as $player): ?>
                        <tr data-search="<?= e($search($player)) ?>" x-show="$el.dataset.search.includes(q.trim().toLowerCase())">
                            <td>
                                <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $player->name])) ?>" class="font-semibold text-white hover:text-blue-300"><?= e($player->name) ?></a>
                                <?php if ($player->servername): ?><span class="block text-xs text-zinc-500"><?= e($player->servername) ?></span><?php endif; ?>
                            </td>
                            <td><?= e(muvoke_class_name($player->class) ?: '—') ?></td>
                            <td class="text-center font-display font-bold text-white"><?= e($player->level) ?></td>
                            <td>
                                <?= e(config("map.{$player->mapnumber}.name") ?: '—') ?>
                                <span class="block text-xs text-zinc-500"><?= e($player->mapx) ?> × <?= e($player->mapy) ?></span>
                            </td>
                            <td>
                                <?php if ($player->guild): ?>
                                    <a href="<?= e(to('profile.show', ['type' => 'guild', 'name' => $player->guild])) ?>" class="flex items-center gap-2 hover:text-blue-300">
                                        <?= muvoke_mark($player->mark, 'h-5 w-5', 40) ?>
                                        <?= e($player->guild) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-zinc-700">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="<?= (int) $player->vip === 0 ? 'chip' : 'chip-gold' ?>"><?= e($vip[$player->vip] ?? '—') ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="p-5" x-show="shown === 0" x-cloak>
            <p class="empty">Nenhum jogador encontrado para essa busca.</p>
        </div>
    <?php else: ?>
        <div class="p-5">
            <p class="empty">Nenhum jogador online no momento.</p>
        </div>
    <?php endif; ?>
</section>
