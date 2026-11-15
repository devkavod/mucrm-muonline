<?php
/* Info.vue — informações do servidor em abas (Servidores, Eventos, Comandos, Vantagens VIP). */
require_once base_path('themes/muvoke/_helpers.php');

/*
 * Conteúdo fixo do tema (o backend não envia estes dados).
 * Edite aqui os planos VIP e os comandos do seu servidor.
 */
$plans = ['Free', 'Silver', 'Gold'];

$vips = [
    ['resource' => 'Alterar Nickname', 'values' => [false, true, true]],
    ['resource' => 'Resets Acumulativos', 'values' => [true, true, true]],
    ['resource' => 'Master Reset', 'values' => [false, false, true]],
];

$commands = [
    ['command' => '/online', 'description' => 'Verifica se o servidor está online'],
];

$server = muvoke_server();
$name   = $server['name'];
$online = muvoke_online();
$total  = array_sum(array_column($online, 'total'));
$peak   = max(1, ...array_merge([1], array_column($online, 'total')));

$facts = array_values(array_filter([
    ['label' => 'Servidor', 'value' => $server['name']],
    ['label' => 'Versão', 'value' => $server['version']],
    ['label' => 'Experiência', 'value' => $server['experience'], 'gold' => true],
    ['label' => 'Drop', 'value' => $server['drop']],
    ['label' => 'Level máximo', 'value' => $server['max_level']],
    ['label' => 'Pontos máximos', 'value' => $server['max_points'] !== '0' ? $server['max_points'] : ''],
    ['label' => 'Tipo de reset', 'value' => $server['type_reset']],
], static fn($row) => $row['value'] !== ''));

$tabs = [
    ['id' => 'servidores', 'label' => 'Servidores'],
    ['id' => 'eventos', 'label' => 'Eventos'],
    ['id' => 'comandos', 'label' => 'Comandos'],
    ['id' => 'vip', 'label' => 'Vantagens VIP'],
];

$aside = '<div class="flex flex-wrap gap-3">'
    . '<div class="rounded-2xl border border-white/10 bg-black/55 px-6 py-4 text-center backdrop-blur-sm"><p class="text-[11px] uppercase text-zinc-400">Status</p>'
    . '<p class="mt-1 flex items-center justify-center gap-2 font-display text-lg font-extrabold text-emerald-400">Online</p></div>'
    . '<div class="rounded-2xl border border-white/10 bg-black/55 px-6 py-4 text-center backdrop-blur-sm"><p class="text-[11px] uppercase text-zinc-400">Jogadores</p>'
    . '<p class="mt-1 font-display text-lg font-extrabold text-white">' . e(muvoke_money($total)) . '</p></div>'
    . ($server['experience'] !== ''
        ? '<div class="rounded-2xl border border-blue-500/30 bg-black/55 px-6 py-4 text-center backdrop-blur-sm"><p class="text-[11px] uppercase text-zinc-400">Experiência</p>'
            . '<p class="display text-gold mt-1 text-lg">' . e($server['experience']) . '</p></div>'
        : '')
    . '</div>';
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Informações gerais',
    'title'    => 'Conheça o',
    'gold'     => $name,
    'subtitle' => 'Configurações, servidores online, eventos automáticos, comandos e vantagens VIP.',
    'aside'    => $aside,
]) ?>

<div class="scroll-mt-24 space-y-5" id="info-panel"
    x-data="{
        tab: 'servidores',
        tabs: <?= muvoke_json(array_column($tabs, 'id')) ?>,
        choose(id, scroll = false) {
            this.tab = id;
            window.history.replaceState(window.history.state, '', '#' + id);
            if (scroll) this.$nextTick(() => this.$root.scrollIntoView({ behavior: 'smooth', block: 'start' }));
        },
        init() {
            const hash = window.location.hash.replace('#', '');
            if (this.tabs.includes(hash)) this.choose(hash, true);
        }
    }">
    <div class="flex justify-center">
        <div class="tabs" role="tablist">
            <?php foreach ($tabs as $item): ?>
                <button type="button" role="tab" :aria-selected="tab === '<?= e($item['id']) ?>'"
                    :class="tab === '<?= e($item['id']) ?>' ? 'tab-on' : 'tab'" @click="choose('<?= e($item['id']) ?>')">
                    <?= e($item['label']) ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Servidores -->
    <div x-show="tab === 'servidores'" class="grid items-start gap-5 lg:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="card-head"><h2 class="card-title">Configuração</h2></div>
            <dl class="divide-y divide-zinc-800/70">
                <?php foreach ($facts as $row): ?>
                    <div class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm">
                        <dt class="text-zinc-400"><?= e($row['label']) ?></dt>
                        <dd class="font-display font-bold <?= !empty($row['gold']) ? 'text-blue-400' : 'text-white' ?>"><?= e($row['value']) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>

        <div class="card overflow-hidden">
            <div class="card-head">
                <h2 class="card-title">Servidores</h2>
                <span class="chip-ok"><?= e(muvoke_money($total)) ?> online</span>
            </div>
            <?php if ($online): ?>
                <ul class="space-y-5 p-5">
                    <?php foreach ($online as $row): ?>
                        <li>
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-semibold text-zinc-100"><?= e($row['name']) ?></span>
                                <span class="font-display font-bold text-white"><?= e(muvoke_money($row['total'])) ?> <span class="text-xs font-semibold text-zinc-500">online</span></span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-zinc-800">
                                <div class="h-full rounded-full bg-gradient-to-r from-blood-500 via-blue-500 to-blue-300" style="width: <?= e(round(($row['total'] / $peak) * 100)) ?>%"></div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="px-5 py-12 text-center text-sm text-zinc-500">Nenhum servidor listado no momento.</p>
            <?php endif; ?>
            <div class="border-t border-zinc-800 p-4">
                <a href="<?= e(to('players.online')) ?>" class="btn-primary btn-sm w-full">Ver jogadores online</a>
            </div>
        </div>
    </div>

    <!-- Eventos -->
    <div x-show="tab === 'eventos'" x-cloak class="space-y-5" x-data="muvokeEvents(<?= muvoke_json(muvoke_events('daily')) ?>, <?= muvoke_json(muvoke_events('weekly')) ?>)">
        <template x-for="group in [{ label: 'Eventos diários', list: dailyList }, { label: 'Eventos semanais', list: weeklyList }]" :key="group.label">
            <div class="card overflow-hidden">
                <div class="card-head">
                    <h2 class="card-title" x-text="group.label"></h2>
                    <span class="text-xs text-zinc-500">Horário de Brasília (UTC−3)</span>
                </div>
                <div x-show="group.list.length" class="grid gap-px bg-zinc-800/70 md:grid-cols-2">
                    <template x-for="event in group.list" :key="event.kind + '-' + event.name">
                        <article class="bg-panel p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <h3 class="truncate font-display text-base font-extrabold uppercase text-white" x-text="event.name"></h3>
                                    <p x-show="event.kind === 'weekly'" class="mt-0.5 text-xs capitalize text-zinc-500" x-text="event.days.join(', ')"></p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <span x-show="event.diff <= 300" class="chip-ok">Começando</span>
                                    <p class="font-mono text-sm font-bold tabular-nums" :class="event.diff <= 300 ? 'mt-1 text-emerald-400' : 'text-blue-400'" x-text="event.countdown"></p>
                                </div>
                            </div>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                <template x-for="time in event.times" :key="time">
                                    <span class="rounded-md px-2 py-0.5 font-mono text-xs"
                                        :class="time === event.at ? 'bg-gradient-to-b from-[#ffc24a] to-[#ff7a1a] font-bold text-[#2a0c00]' : 'bg-zinc-900 text-zinc-400'" x-text="time"></span>
                                </template>
                            </div>
                        </article>
                    </template>
                </div>
                <p x-show="!group.list.length" class="px-5 py-10 text-center text-sm text-zinc-500">Nenhum evento configurado.</p>
            </div>
        </template>
    </div>

    <!-- Comandos -->
    <div x-show="tab === 'comandos'" x-cloak class="card overflow-hidden" x-data="muvokeCopy()">
        <div class="card-head">
            <h2 class="card-title">Comandos do jogo</h2>
            <span class="text-xs text-zinc-500">Clique para copiar</span>
        </div>
        <?php if ($commands): ?>
            <ul class="divide-y divide-zinc-800/70">
                <?php foreach ($commands as $item): ?>
                    <li class="flex flex-col gap-2 px-5 py-4 sm:flex-row sm:items-center sm:gap-5">
                        <button type="button" :title="copied === <?= muvoke_json($item['command']) ?> ? 'Copiado!' : 'Copiar comando'" @click="copy(<?= muvoke_json($item['command']) ?>)"
                            class="group flex shrink-0 items-center gap-2 self-start rounded-lg border border-zinc-800 bg-black/40 px-3 py-1.5 font-mono text-sm font-bold text-blue-300 transition-colors hover:border-blue-500/50 sm:min-w-40">
                            <?= e($item['command']) ?>
                            <span class="ml-auto" x-show="copied === <?= muvoke_json($item['command']) ?>" x-cloak><i data-lucide="copy-check" class="h-3.5 w-3.5 text-emerald-400"></i></span>
                            <span class="ml-auto" x-show="copied !== <?= muvoke_json($item['command']) ?>"><i data-lucide="copy" class="h-3.5 w-3.5 text-zinc-600 group-hover:text-blue-400"></i></span>
                        </button>
                        <span class="text-sm text-zinc-300"><?= e($item['description']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="px-5 py-12 text-center text-sm text-zinc-500">Nenhum comando cadastrado.</p>
        <?php endif; ?>
    </div>

    <!-- VIP -->
    <div x-show="tab === 'vip'" x-cloak class="space-y-5">
        <div class="card overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-800">
                        <th class="px-6 py-4 font-display text-[11px] font-bold uppercase text-zinc-500">Recurso</th>
                        <?php foreach ($plans as $index => $plan): $last = $index === count($plans) - 1; ?>
                            <th class="w-36 px-4 py-4 text-center <?= $last ? 'bg-blue-950/50' : '' ?>">
                                <span class="inline-flex items-center gap-1.5 font-display text-sm font-extrabold uppercase <?= $last ? 'text-gold' : ($index === 0 ? 'text-zinc-400' : 'text-zinc-100') ?>">
                                    <?php if ($last): ?><i data-lucide="crown" class="h-[15px] w-[15px] text-blue-400"></i><?php endif; ?>
                                    <?= e($plan) ?>
                                </span>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/70">
                    <?php foreach ($vips as $vip): ?>
                        <tr class="hover:bg-zinc-900/40">
                            <td class="px-6 py-3.5 font-semibold text-zinc-200"><?= e($vip['resource']) ?></td>
                            <?php foreach ($vip['values'] as $index => $value): ?>
                                <td class="px-4 py-3.5 <?= $index === count($plans) - 1 ? 'bg-blue-950/50' : '' ?>">
                                    <span class="mx-auto flex h-7 w-7 items-center justify-center rounded-full <?= $value ? 'bg-emerald-500/15 text-emerald-400' : 'bg-zinc-800/80 text-zinc-600' ?>" aria-label="<?= $value ? 'Sim' : 'Não' ?>">
                                        <i data-lucide="<?= $value ? 'check' : 'x' ?>" class="h-[15px] w-[15px]" stroke-width="3"></i>
                                    </span>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="text-center">
            <a href="<?= e(to('donation')) ?>" class="btn-primary">Quero ser VIP</a>
        </div>
    </div>
</div>
