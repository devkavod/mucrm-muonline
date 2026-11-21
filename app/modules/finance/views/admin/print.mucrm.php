<?php
$money = fn ($v) => 'R$ ' . number_format((float) $v, 2, ',', '.');
?>
<div class="actions">
    <button type="button" class="btn" onclick="window.print()">Imprimir / salvar PDF</button>
    <a class="btn secondary" href="<?= e(to('admin.finance.reports') . '?period=between&from=' . urlencode($from) . '&to=' . urlencode($to)) ?>">Voltar</a>
</div>

<h1>Relatório financeiro</h1>
<p class="muted">Período: <?= e(date('d/m/Y', strtotime($from))) ?> até <?= e(date('d/m/Y', strtotime($to))) ?></p>

<div class="grid">
    <div class="card"><span class="muted">Receitas</span><strong><?= e($money($summary['revenue'])) ?></strong></div>
    <div class="card"><span class="muted">Despesas</span><strong><?= e($money($summary['expenses'])) ?></strong></div>
    <div class="card"><span class="muted">Lucro</span><strong><?= e($money($summary['profit'])) ?></strong></div>
    <div class="card"><span class="muted">Vendas</span><strong><?= e((int) $summary['sales_count']) ?></strong></div>
</div>

<h2>Receitas por origem</h2>
<table>
    <thead><tr><th>Origem</th><th>Total</th></tr></thead>
    <tbody>
        <?php foreach ($by_origin as $row): ?>
        <tr><td><?= e($row['label']) ?></td><td><?= e($money($row['total'])) ?></td></tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h2>Despesas por categoria</h2>
<table>
    <thead><tr><th>Categoria</th><th>Total</th></tr></thead>
    <tbody>
        <?php if (!$by_category): ?>
        <tr><td colspan="2">Sem despesas pagas.</td></tr>
        <?php else: foreach ($by_category as $row): ?>
        <tr><td><?= e($row['label']) ?></td><td><?= e($money($row['total'])) ?></td></tr>
        <?php endforeach; endif; ?>
    </tbody>
</table>

<h2>Movimentações</h2>
<table>
    <thead>
        <tr>
            <th>Data</th>
            <th>Tipo</th>
            <th>Título</th>
            <th>Categoria</th>
            <th>Status</th>
            <th>Valor</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td><?= e(!empty($row['occurred_at']) ? date('d/m/Y H:i', strtotime((string) $row['occurred_at'])) : '—') ?></td>
            <td><?= ($row['direction'] ?? '') === 'income' ? 'Entrada' : 'Saída' ?></td>
            <td><?= e($row['title'] ?? '') ?></td>
            <td><?= e($row['category'] ?? '') ?></td>
            <td><?= e($row['status'] ?? '') ?></td>
            <td><?= e($money($row['amount'] ?? 0)) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 250); });</script>
