<div class="bg-zinc-950 text-zinc-400">
    <div class="p-2 border-b border-blue-950/80 bg-gradient-to-r from-blue-900/30 via-blue-900/20 to-transparent flex items-center justify-between">
        <?= view('_components.web.title', ['title' => 'Rankings']) ?>
    </div>
    <div class="p-4 space-y-8">
        <?= view('ranking.links') ?>
        <div class="p-6 bg-amber-600/5 text-amber-400 flex items-center gap-3 text-sm">
            <i data-lucide="info" class="w-5 h-5"></i>
            Selecione o ranking que deseja visualizar
        </div>
    </div>
</div>