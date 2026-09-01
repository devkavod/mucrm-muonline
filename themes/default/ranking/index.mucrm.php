<div class="bg-zinc-950 text-zinc-400">
    <?= view('components.web.title', ['title' => 'Rankings']) ?>
    <div class="p-4 space-y-8">
        <?= view('ranking.links') ?>
        <div class="p-6 bg-amber-600/5 text-amber-400 flex items-center gap-3 text-sm">
            <i data-lucide="info" class="w-5 h-5"></i>
            Selecione o ranking que deseja visualizar
        </div>
    </div>
</div>