<?= view('_components.web.account-panel') ?>
<?= view('_components.web.events-button') ?>
<?= view('_components.web.event-champions') ?>
<?= view('_components.web.top-donors') ?>

<div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Informações']) ?>
    <div class="p-5">
        <?= view('_components.web.servers-online') ?>
        <?= view('_components.web.stat-row', ['label' => 'Nome', 'value' => config('app.server.name')]) ?>
        <?= view('_components.web.stat-row', ['label' => 'Versão', 'value' => config('app.server.version')]) ?>
        <?= view('_components.web.stat-row', ['label' => 'Experiência', 'value' => config('app.server.experience'), 'value_class' => 'text-brand-400']) ?>
        <?= view('_components.web.stat-row', ['label' => 'Drop', 'value' => config('app.server.bug_bless')]) ?>
        <?= view('_components.web.stat-row', ['label' => 'Máx. Level', 'value' => config('app.server.max_level')]) ?>
        <?= view('_components.web.stat-row', ['label' => 'Máx. Pontos', 'value' => number_format((float) config('app.server.max_points'), 0, ',', '.')]) ?>
        <?= view('_components.web.stat-row', ['label' => 'Tipo de Reset', 'value' => config('app.server.type_reset')]) ?>

        <span class="mb-2 mt-4 block text-[11px] font-semibold uppercase tracking-wider text-bronze-300">Equipe</span>
        <?php if ($staffs = get_staffs()): ?>
            <?php foreach ($staffs as $staff): ?>
                <?php $staffOff = strtolower((string) $staff['status']) === 'offline'; ?>
                <?= view('_components.web.stat-row', ['label' => $staff['name'], 'value' => ucfirst((string) $staff['status']), 'value_class' => $staffOff ? 'text-red-500' : 'text-brand-400']) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <?= view('_components.web.stat-row', ['label' => 'Nenhum membro ativo', 'value' => '']) ?>
        <?php endif; ?>
    </div>
</div>
