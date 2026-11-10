<div class="rounded-sm border border-zinc-800/60 bg-zinc-950">
    <?= view('_components.web.panel-head', ['title' => 'Rankings']) ?>
    <?= view('ranking.links') ?>

    <div class="flex flex-col items-center gap-3 px-6 py-20 text-center">
        <i data-lucide="trophy" class="h-10 w-10 text-bronze-400"></i>
        <p class="font-serif text-lg font-bold text-bronze-100">Escolha um ranking</p>
        <p class="text-sm text-zinc-500">Selecione uma categoria acima para ver os melhores do servidor.</p>
    </div>
</div>
