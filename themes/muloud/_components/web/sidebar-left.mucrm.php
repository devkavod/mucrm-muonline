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

if (config('app.plugins.workshop.active') ?? false) {
    $accountMenu[] = ['label' => 'Oficina', 'route' => 'plugins.workshop.index'];
}

if (config('app.plugins.auction.active')) {
    $accountMenu[] = ['label' => 'Leilões', 'route' => 'plugins.auction'];
}

$accountMenu[] = ['label' => 'Sorteios', 'route' => 'plugins.raffles'];
$accountMenu[] = ['label' => 'Meus Prêmios', 'route' => 'plugins.prizes'];

$serverInfo = [
    ['label' => 'Nome', 'value' => config('app.server.name')],
    ['label' => 'Versão', 'value' => config('app.server.version')],
    ['label' => 'Experiência', 'value' => config('app.server.experience')],
    ['label' => 'Drop', 'value' => config('app.server.bug_bless')],
    ['label' => 'Level máximo', 'value' => config('app.server.max_level')],
    ['label' => 'Pontos máximos', 'value' => number_format((float) config('app.server.max_points'), 0, ',', '.')],
    ['label' => 'Tipo de reset', 'value' => trim((string) config('app.server.type_reset'))],
];

$onlineTotals = get_accounts_online();
?>

<!-- Painel do usuário -->
<section class="ml-panel">
    <div class="ml-panel__head">
        <h2><?= logged() ? 'Minha Conta' : 'Painel do Usuário' ?></h2>
    </div>

    <div class="ml-panel__body">
        <?php if (logged()): ?>
            <div class="ml-account">
                <span class="ml-account__avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr((string) account()->memb_name, 0, 1))) ?></span>
                <div class="min-w-0">
                    <small>Bem-vindo de volta</small>
                    <strong><?= e(account()->memb_name) ?></strong>
                </div>
            </div>

            <dl class="ml-info">
                <div>
                    <dt>Plano</dt>
                    <dd class="is-gold"><?= e(config('app.vip.types')[account()->account_plan()] ?? 'Padrão') ?></dd>
                </div>
                <div>
                    <dt>Expira em</dt>
                    <dd><?= e(account()->AccountExpireDate->to_date_br()) ?></dd>
                </div>
                <?php foreach (account()->get_coins() as $coin): ?>
                    <div>
                        <dt><?= e($coin['name']) ?></dt>
                        <dd class="is-hot"><?= e($coin['value']) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>

            <nav class="ml-usermenu" aria-label="Menu da conta">
                <?php foreach ($accountMenu as $item): ?>
                    <?php $active = to($item['route'])->is_route(); ?>
                    <a href="<?= e(to($item['route'])) ?>"
                        class="<?= $active ? 'is-active' : '' ?>"
                        <?= $active ? 'aria-current="page"' : '' ?>>
                        <?= e($item['label']) ?>
                        <svg viewBox="0 0 12 12" aria-hidden="true"><path d="m4.5 3 3 3-3 3" /></svg>
                    </a>
                <?php endforeach; ?>
            </nav>

            <a href="<?= e(to('user.logout')) ?>" class="ml-btn ml-btn--danger ml-btn--block">Sair da conta</a>
        <?php else: ?>
            <form action="<?= e(to('user.auth')) ?>" method="POST" class="ml-login">
                <?= csrf() ?>
                <?= view('_components.web.alert-message') ?>

                <label class="ml-field">
                    <span>Login</span>
                    <input type="text" name="username" id="username" placeholder="Digite seu login" autocomplete="username" required />
                </label>
                <?= view('_components.web.input-error', ['name' => 'username']) ?>

                <label class="ml-field">
                    <span>Senha</span>
                    <input type="password" name="upassword" id="password" placeholder="Digite sua senha" autocomplete="current-password" required />
                </label>
                <?= view('_components.web.input-error', ['name' => 'upassword']) ?>

                <a href="<?= e(to('recover.password')) ?>" class="ml-login__forgot">Esqueceu a senha?</a>

                <button type="submit" class="ml-btn ml-btn--block">Entrar</button>

                <p class="ml-login__signup">
                    Ainda não tem conta? <a href="<?= e(to('register')) ?>">Cadastre-se</a>
                </p>
            </form>
        <?php endif; ?>
    </div>
</section>

<!-- Download -->
<a href="<?= e(to('download')) ?>" class="ml-promo" style="--ml-promo: url('<?= e(theme_src('images/bg-king.jpg')) ?>');">
    <span class="ml-promo__eyebrow">Cliente completo</span>
    <strong>Baixar o jogo</strong>
    <span class="ml-promo__meta"><?= e(config('app.server.version')) ?> · Instalação rápida</span>
</a>

<!-- Informações do servidor -->
<section class="ml-panel">
    <div class="ml-panel__head">
        <h2>Servidor</h2>
        <a href="<?= e(to('info')) ?>">Detalhes</a>
    </div>

    <div class="ml-panel__body">
        <dl class="ml-info">
            <?php foreach ($serverInfo as $info): ?>
                <div>
                    <dt><?= e($info['label']) ?></dt>
                    <dd><?= e($info['value']) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>

        <?php if ($onlineTotals): ?>
            <div class="ml-online">
                <p class="ml-online__title">Status online</p>
                <?php foreach ($onlineTotals as $server => $total): ?>
                    <div class="ml-online__row">
                        <div>
                            <span><?= e($server) ?></span>
                            <strong><?= e(number_format((int) $total, 0, ',', '.')) ?></strong>
                        </div>
                        <span class="ml-online__bar"><i style="width: <?= e((string) min(100, max(4, (int) $total))) ?>%"></i></span>
                    </div>
                <?php endforeach; ?>
                <a href="<?= e(to('players.online')) ?>" class="ml-online__all">Ver jogadores online</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Equipe -->
<section class="ml-panel">
    <div class="ml-panel__head">
        <h2>Equipe</h2>
    </div>

    <div class="ml-panel__body">
        <?php $staffs = get_staffs(); ?>
        <?php if (!empty($staffs)): ?>
            <ul class="ml-staff">
                <?php foreach ($staffs as $staff): ?>
                    <?php $staffOnline = strtolower((string) $staff['status']) === 'online'; ?>
                    <li>
                        <span class="ml-staff__dot <?= $staffOnline ? 'is-on' : '' ?>" aria-hidden="true"></span>
                        <span class="ml-staff__name"><?= e($staff['name']) ?></span>
                        <span class="ml-staff__status"><?= $staffOnline ? 'Online' : 'Offline' ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="ml-empty">Nenhum membro ativo no momento.</p>
        <?php endif; ?>
    </div>
</section>

<!-- Eventos -->
<section class="ml-panel" x-data="{ tab: 'daily' }">
    <div class="ml-panel__head">
        <h2>Eventos</h2>
        <div class="ml-tabs" role="tablist">
            <button type="button" role="tab" @click="tab = 'daily'" :class="tab === 'daily' && 'is-active'">Diários</button>
            <button type="button" role="tab" @click="tab = 'weekly'" :class="tab === 'weekly' && 'is-active'">Semanais</button>
        </div>
    </div>

    <div class="ml-panel__body"
        x-data="eventTimers(<?= e(collect(config('events.daily'))) ?>, <?= e(collect(config('events.weekly'))) ?>)"
        x-init="start()">
        <ul class="ml-events" x-show="tab === 'daily'">
            <template x-for="event in dailyList" :key="event.name">
                <li :class="event.diff <= 60 && 'is-soon'">
                    <span x-text="event.name"></span>
                    <time x-text="event.countdown"></time>
                </li>
            </template>
            <li x-show="dailyList.length === 0" class="ml-empty">Nenhum evento diário configurado.</li>
        </ul>

        <ul class="ml-events" x-show="tab === 'weekly'" x-cloak>
            <template x-for="event in weeklyList" :key="event.name">
                <li :class="event.diff <= 60 && 'is-soon'">
                    <span>
                        <span x-text="event.name"></span>
                        <small x-text="event.dayName"></small>
                    </span>
                    <time x-text="event.countdown"></time>
                </li>
            </template>
            <li x-show="weeklyList.length === 0" class="ml-empty">Nenhum evento semanal configurado.</li>
        </ul>
    </div>
</section>
