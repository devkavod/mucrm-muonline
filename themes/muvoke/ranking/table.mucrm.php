<?php
/* Ranking aberto (estilo "table" da config → visualização padrão em tabela). */
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Hall da fama',
    'title'    => 'Rankings do',
    'gold'     => 'servidor',
    'subtitle' => 'Os melhores jogadores e guilds de cada categoria, atualizados direto do jogo.',
]) ?>

<div class="grid items-start gap-5 lg:grid-cols-[280px_1fr]">
    <?= view('ranking.links') ?>
    <?= view('ranking.board', ['ranking' => $ranking ?? [], 'style' => 'table']) ?>
</div>
