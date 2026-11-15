<?php
/* Rankings.vue sem categoria aberta: lista as categorias e pede para escolher uma. */
$boards = (array) config('rankings.geral_stats.rankings', []);
?>
<?= view('_components.web.page-header', [
    'eyebrow'  => 'Hall da fama',
    'title'    => 'Rankings do',
    'gold'     => 'servidor',
    'subtitle' => 'Os melhores jogadores e guilds de cada categoria, atualizados direto do jogo.',
]) ?>

<?php if ($boards): ?>
    <div class="grid items-start gap-5 lg:grid-cols-[280px_1fr]">
        <?= view('ranking.links', ['active' => '']) ?>

        <div class="card flex flex-col items-center px-6 py-16 text-center">
            <p class="font-display text-lg font-extrabold uppercase text-white">Escolha um ranking</p>
            <p class="mt-1 text-sm text-zinc-500">Selecione a categoria que deseja visualizar.</p>
        </div>
    </div>
<?php else: ?>
    <div class="card flex flex-col items-center px-6 py-16 text-center">
        <p class="font-display text-lg font-extrabold uppercase text-white">Nenhum ranking configurado</p>
        <p class="mt-1 text-sm text-zinc-500">Os rankings aparecem aqui assim que forem ativados no painel.</p>
    </div>
<?php endif; ?>
