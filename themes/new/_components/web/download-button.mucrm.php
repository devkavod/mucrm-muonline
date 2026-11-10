<?php /* Botão de download — placeholder: o design final deste bloco será feito à parte. */ ?>
<a href="<?= e(to('download')) ?>" class="flex h-[100px] items-center gap-4 overflow-hidden rounded-sm bg-gradient-to-br from-brand-600 to-brand-700 px-5 transition hover:brightness-110 lg:h-[120px]">
    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border border-brand-300/40 bg-surface/30 text-brand-50">
        <i data-lucide="download" class="h-7 w-7"></i>
    </span>
    <span>
        <span class="block font-serif text-2xl font-bold uppercase leading-none text-white">Download</span>
        <span class="mt-1 block text-xs text-brand-100">Cliente do jogo <?= e(config('app.server.version')) ?></span>
    </span>
</a>
