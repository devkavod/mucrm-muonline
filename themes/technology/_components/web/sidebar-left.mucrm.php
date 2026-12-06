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

<!-- Painel de Controle -->
<div class="box">
    <div class="header">Painel de Controle</div>

    <div id="Panel">

        <?php if (logged()): ?>

            <ul class="list">
                <li>&raquo; Olá, <span><?= e(account()->memb_name) ?></span></li>
                <li>&raquo; Plano: <span><?= e(config('app.vip.types')[account()->account_plan()] ?? 'Padrão') ?></span></li>
                <li>&raquo; Expira em: <span><?= e(account()->AccountExpireDate->to_date_br()) ?></span></li>
                <?php foreach (account()->get_coins() as $coin): ?>
                    <li>&raquo; <?= e($coin['name']) ?>: <span><?= e($coin['value']) ?></span></li>
                <?php endforeach; ?>
            </ul>

            <ul class="list tc-panel-links">
                <?php foreach ($accountMenu as $item): ?>
                    <li><a href="<?= e(to($item['route'])) ?>" class="<?= to($item['route'])->is_route() ? 'is-active' : '' ?>">&raquo; <?= e($item['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>

            <div class="tc-frm-row">
                <a href="<?= e(to('user.logout')) ?>" class="btnform">Sair</a>
            </div>

        <?php else: ?>

            <form id="frm-login" action="<?= e(to('user.auth')) ?>" method="POST">

                <?= csrf() ?>

                <?= view('_components.web.alert-message') ?>

                <label for="username" class="sr-only">Usuário</label>
                <input type="text" name="username" id="username" placeholder="Usuário" autocomplete="username" required />
                <?= view('_components.web.input-error', ['name' => 'username']) ?>

                <label for="password" class="sr-only">Senha</label>
                <input type="password" name="upassword" id="password" placeholder="Senha" autocomplete="current-password" required />
                <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                <div class="tc-frm-row">
                    <a href="<?= e(to('recover.password')) ?>">Recuperar Senha</a>
                    <button type="submit" class="btnform">Logar</button>
                </div>

                <p class="tc-frm-register">Não tem conta? <a href="<?= e(to('register')) ?>">Cadastre-se</a></p>

            </form>

        <?php endif; ?>

    </div>
</div>

<!-- Configurações -->
<div class="box">
    <div class="header">Configurações</div>
    <ul class="list">
        <?php foreach ($serverInfo as $info): ?>
            <li>&raquo; <?= e($info['label']) ?>: <span><?= e((string) $info['value']) ?></span></li>
        <?php endforeach; ?>
    </ul>
</div>

<!-- Informações -->
<div class="box">
    <div class="header">Informações</div>
    <ul class="list">
        <li>&raquo; Total de Contas: <span><?= e($count('MEMB_INFO')) ?></span></li>
        <li>&raquo; Total de Personagens: <span><?= e($count('Character')) ?></span></li>
        <li>&raquo; Total de Guilds: <span><?= e($count('Guild')) ?></span></li>
        <li>&raquo; Online Agora: <a href="<?= e(to('players.online')) ?>"><b><?= e((string) $online) ?></b></a></li>
    </ul>
</div>

<!-- Servidores -->
<div class="box">
    <div class="header">Servidores</div>
    <div id="Servers">
        <ul>
            <?php foreach ($servers as $server => $total): ?>
                <?php $percent = $online > 0 ? max(4, (int) round(((int) $total / max(1, $online)) * 100)) : 4; ?>
                <li>
                    <span class="tc-server">
                        <b><?= e((string) $server) ?></b>
                        <span><?= e((string) $total) ?> online</span>
                    </span>
                    <span class="ServerCount-track"><span class="ServerCount" style="width: <?= $percent ?>%;"></span></span>
                </li>
            <?php endforeach; ?>
            <?php if (count($servers) === 0): ?>
                <li>Nenhum servidor encontrado.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<!-- Eventos -->
<div class="box"
    x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)"
    x-init="start()">
    <div class="header">Eventos</div>
    <ul class="list">
        <template x-for="event in dailyList" :key="'d' + event.name">
            <li class="tc-ev">&raquo; <span class="tc-ev-name" x-text="event.name"></span> <b class="tc-ev-time" :class="event.diff <= 60 && 'is-soon'" x-text="event.countdown"></b></li>
        </template>
        <template x-for="event in weeklyList" :key="'w' + event.name">
            <li class="tc-ev">&raquo; <span class="tc-ev-name" x-text="event.name + ' (' + event.dayName + ')'"></span> <b class="tc-ev-time" :class="event.diff <= 60 && 'is-soon'" x-text="event.countdown"></b></li>
        </template>
        <li x-show="dailyList.length === 0 && weeklyList.length === 0">Nenhum evento configurado.</li>
    </ul>
</div>

<!-- Equipe -->
<div class="box">
    <div class="header">Equipe</div>
    <div id="StaffList">
        <ul>
            <?php if (!empty($staffs)): ?>
                <?php foreach ($staffs as $staff): ?>
                    <?php $isOnline = strtolower((string) $staff['status']) === 'online'; ?>
                    <li>
                        <?= e($staff['name']) ?>
                        <span class="tc-stat <?= $isOnline ? 'is-on' : 'is-off' ?>" style="background-image: url('<?= e(theme_src('images/icons/stats.png')) ?>');"><?= $isOnline ? 'Online' : 'Offline' ?></span>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Nenhum membro encontrado.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>
