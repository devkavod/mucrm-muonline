<?php
/* Account/Tickets.vue — chamados em abas (Abertos / Respondidos / Fechados). */
require_once base_path('themes/muvoke/_helpers.php');

$groups = [
    'open'     => muvoke_rows($tickets_open ?? []),
    'answered' => muvoke_rows($tickets_answered ?? []),
    'closed'   => muvoke_rows($tickets_closed ?? []),
];

$tabs = [
    'open'     => ['Abertos', 'aberto'],
    'answered' => ['Respondidos', 'respondido'],
    'closed'   => ['Fechados', 'fechado'],
];

$initial = $groups['answered'] ? 'answered' : 'open';

$actions = '<a href="' . e(to('user.tickets.create')) . '" class="btn-primary btn-sm">Abrir chamado</a>';
?>
<?= view('_components.web.page-start', [
    'title'       => 'Suporte',
    'description' => 'Fale com a equipe. Acompanhe aqui as respostas dos seus chamados.',
    'crumbs'      => [['label' => 'Painel', 'href' => (string) to('user.panel')]],
    'actions'     => $actions,
]) ?>
    <div x-data="{ tab: '<?= $initial ?>' }" class="space-y-5">
        <div class="tabs">
            <?php foreach ($tabs as $id => [$label]): ?>
                <button type="button" :class="tab === '<?= $id ?>' ? 'tab-on' : 'tab'" @click="tab = '<?= $id ?>'">
                    <?= e($label) ?>
                    <span class="ml-1 opacity-70"><?= e(count($groups[$id])) ?></span>
                </button>
            <?php endforeach; ?>
        </div>

        <?php foreach ($tabs as $id => [$label, $singular]): ?>
            <div x-show="tab === '<?= $id ?>'" <?= $id === $initial ? '' : 'x-cloak' ?>>
                <?php if (!$groups[$id]): ?>
                    <p class="empty">Nenhum chamado <?= e($singular) ?>.</p>
                <?php else: ?>
                    <ul class="space-y-3">
                        <?php foreach ($groups[$id] as $ticket): ?>
                            <?= view('_components.web.ticket-row', ['ticket' => $ticket, 'status' => $id]) ?>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?= view('_components.web.page-end') ?>
