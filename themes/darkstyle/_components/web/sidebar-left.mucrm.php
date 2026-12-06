<?php
$accountMenu = [
    ['label' => 'Minha Conta', 'route' => 'user.panel'],
];

if (config('user.exchange.active')) {
    $accountMenu[] = ['label' => 'Troca de Moedas', 'route' => 'plugins.coin.index'];
}

if (config('app.plugins.market_character.active')) {
    $accountMenu[] = ['label' => 'Vender Personagem', 'route' => 'plugins.market.character.index'];
}

if (config('app.plugins.market_items.active')) {
    $accountMenu[] = ['label' => 'Mercado de Itens', 'route' => 'plugins.market.item.index'];
}

if (config('app.plugins.recycle.active')) {
    $accountMenu[] = ['label' => 'Reciclar Itens', 'route' => 'plugins.recycle.index'];
}

if (config('app.plugins.auction.active')) {
    $accountMenu[] = ['label' => 'Leilões', 'route' => 'plugins.auction'];
}

$accountMenu[] = ['label' => 'Meus Prêmios', 'route' => 'plugins.prizes'];

$serverInfo = [
    ['label' => 'Nome', 'value' => config('app.server.name')],
    ['label' => 'Versão', 'value' => config('app.server.version')],
    ['label' => 'Experiência', 'value' => config('app.server.experience')],
    ['label' => 'Drop', 'value' => config('app.server.bug_bless')],
    ['label' => 'Máx. Level', 'value' => config('app.server.max_level')],
    ['label' => 'Máx. Pontos', 'value' => number_format((float) config('app.server.max_points'), 0, ',', '.')],
    ['label' => 'Tipo de Reset', 'value' => config('app.server.type_reset')],
];

// Totais do servidor (box "Informações" do modelo).
$count = static function (string $table): string {
    try {
        return number_format((float) \DB::table($table)->count(), 0, ',', '.');
    } catch (\Throwable $e) {
        return '-';
    }
};

$servers = (array) get_accounts_online();
$online  = array_sum(array_map('intval', $servers));
$staffs  = get_staffs();
?>

<!-- Painel -->
<div x-data="{ show: true }">
    <h3 @click="show = !show" title="Clique aqui para abrir/fechar o bloco abaixo." style="background-image: url('<?= e(theme_src('images/titleL.png')) ?>');">Painel</h3>
    <div class="sidebox" x-show="show" x-transition>
        <div id="Panel">

            <?php if (logged()): ?>

                <ul>
                    <li>&raquo; Bem Vindo: <b><?= e(account()->memb_name) ?></b></li>
                    <li>&raquo; Tipo de Conta: <b><?= e(config('app.vip.types')[account()->account_plan()] ?? 'Free') ?></b></li>
                    <li>&raquo; Expira em: <b><?= e(account()->AccountExpireDate->to_date_br()) ?></b></li>
                    <?php foreach (account()->get_coins() as $coin): ?>
                        <li>&raquo; <?= e($coin['name']) ?>: <b><?= e($coin['value']) ?></b></li>
                    <?php endforeach; ?>
                    <li class="ds-sep"></li>
                    <?php foreach ($accountMenu as $item): ?>
                        <li><a href="<?= e(to($item['route'])) ?>">&raquo; <?= e($item['label']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?= e(to('user.logout')) ?>">&raquo; Deslogar</a></li>
                </ul>

            <?php else: ?>

                <form id="frm-login" action="<?= e(to('user.auth')) ?>" method="POST">

                    <?= csrf() ?>

                    <?= view('_components.web.alert-message') ?>

                    <label for="username">Login:</label>
                    <input type="text" name="username" id="username" autocomplete="username" required />
                    <?= view('_components.web.input-error', ['name' => 'username']) ?>

                    <label for="password">Senha:</label>
                    <input type="password" name="upassword" id="password" autocomplete="current-password" required />
                    <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                    <div class="ds-frm-row">
                        <input type="submit" value="Entrar" />
                    </div>

                    <ul>
                        <li><a href="<?= e(to('register')) ?>">&raquo; Cadastre-se</a></li>
                        <li><a href="<?= e(to('recover.password')) ?>">&raquo; Recuperar Senha</a></li>
                    </ul>

                </form>

            <?php endif; ?>

        </div>
    </div>
</div>

<!-- Informações -->
<div x-data="{ show: true }">
    <h3 @click="show = !show" title="Clique aqui para abrir/fechar o bloco abaixo." style="background-image: url('<?= e(theme_src('images/titleL.png')) ?>');">Informações</h3>
    <div class="sidebox" x-show="show" x-transition>
        <ul>
            <?php foreach ($serverInfo as $info): ?>
                <li>&raquo; <?= e($info['label']) ?>: <b><?= e((string) $info['value']) ?></b></li>
            <?php endforeach; ?>
            <li class="ds-sep"></li>
            <li>&raquo; Total de Contas: <b><?= e($count('MEMB_INFO')) ?></b></li>
            <li>&raquo; Total de Personagens: <b><?= e($count('Character')) ?></b></li>
            <li>&raquo; Total de Guilds: <b><?= e($count('Guild')) ?></b></li>
            <li>&raquo; Online Agora: <a href="<?= e(to('players.online')) ?>"><b><?= e((string) $online) ?></b></a></li>
        </ul>
    </div>
</div>

<!-- Servidores -->
<div x-data="{ show: true }">
    <h3 @click="show = !show" title="Clique aqui para abrir/fechar o bloco abaixo." style="background-image: url('<?= e(theme_src('images/titleL.png')) ?>');">Servidores</h3>
    <div class="sidebox" x-show="show" x-transition>
        <div id="Servers">
            <ul>
                <?php foreach ($servers as $server => $total): ?>
                    <?php $percent = $online > 0 ? (int) round(((int) $total / max(1, $online)) * 100) : 0; ?>
                    <li>
                        &raquo; <?= e((string) $server) ?> : <span class="colr"><b><?= e((string) $total) ?></b></span>
                        <div class="OnlineCount"><div class="ServerCount" style="width: <?= $percent ?>%; background-image: url('<?= e(theme_src('images/gauge.png')) ?>');"></div></div>
                    </li>
                <?php endforeach; ?>
                <?php if (count($servers) === 0): ?>
                    <li>Nenhum servidor encontrado.</li>
                <?php endif; ?>
                <li>Total: <span class="colr"><b><?= e((string) $online) ?></b></span></li>
            </ul>
        </div>
    </div>
</div>

<!-- Eventos -->
<div x-data="{ show: true }">
    <h3 @click="show = !show" title="Clique aqui para abrir/fechar o bloco abaixo." style="background-image: url('<?= e(theme_src('images/titleL.png')) ?>');">Eventos</h3>
    <div class="sidebox" x-show="show" x-transition
        x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)"
        x-init="start()">
        <ul>
            <template x-for="event in dailyList" :key="'d' + event.name">
                <li class="ds-ev">&raquo; <span class="ds-ev-name" x-text="event.name"></span> <b class="ds-ev-time" :class="event.diff <= 60 && 'colr'" x-text="event.countdown"></b></li>
            </template>
            <template x-for="event in weeklyList" :key="'w' + event.name">
                <li class="ds-ev">&raquo; <span class="ds-ev-name" x-text="event.name + ' (' + event.dayName + ')'"></span> <b class="ds-ev-time" :class="event.diff <= 60 && 'colr'" x-text="event.countdown"></b></li>
            </template>
            <li x-show="dailyList.length === 0 && weeklyList.length === 0">Nenhum evento configurado.</li>
        </ul>
    </div>
</div>

<!-- Equipe -->
<div x-data="{ show: true }">
    <h3 @click="show = !show" title="Clique aqui para abrir/fechar o bloco abaixo." style="background-image: url('<?= e(theme_src('images/titleL.png')) ?>');">Equipe</h3>
    <div class="sidebox" x-show="show" x-transition>
        <div id="StaffList">
            <ul>
                <?php if (!empty($staffs)): ?>
                    <?php foreach ($staffs as $staff): ?>
                        <?php $isOnline = strtolower((string) $staff['status']) === 'online'; ?>
                        <li>&raquo; <?= e($staff['name']) ?> - <span class="<?= $isOnline ? 'ds-on' : 'ds-off' ?>"><?= $isOnline ? 'Online' : 'Offline' ?></span></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>Nenhum membro encontrado.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
