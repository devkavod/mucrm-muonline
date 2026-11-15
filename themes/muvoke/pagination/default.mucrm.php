<?php
/* Paginação (Pager.vue): bolinhas com o número da página; a atual em gradiente laranja. */
$pages = $paginator->get_page_numbers();
?>
<?php if ($paginator->lastPage > 1): ?>
    <nav class="flex flex-wrap items-center justify-center gap-1.5 pt-2" aria-label="Paginação">
        <?php if ($paginator->currentPage > 1): ?>
            <a href="<?= $paginator->get_url($paginator->currentPage - 1) ?>" aria-label="Página anterior"
                class="flex h-9 min-w-9 items-center justify-center rounded-full border border-zinc-800 px-3 font-display text-xs font-bold text-zinc-400 transition-colors hover:border-blue-500/50 hover:text-white">&laquo;</a>
        <?php endif; ?>

        <?php foreach ($pages as $number): ?>
            <?php if ($number === '...'): ?>
                <span class="flex h-9 min-w-9 items-center justify-center px-1 font-display text-xs font-bold text-zinc-600">…</span>
            <?php else: ?>
                <a href="<?= $paginator->get_url((int) $number) ?>"
                    class="flex h-9 min-w-9 items-center justify-center rounded-full px-3 font-display text-xs font-bold transition-colors <?= $number == $paginator->currentPage ? 'bg-gradient-to-b from-[#ffc24a] to-[#ff7a1a] text-[#2a0c00]' : 'border border-zinc-800 text-zinc-400 hover:border-blue-500/50 hover:text-white' ?>"><?= (int) $number ?></a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($paginator->currentPage < $paginator->lastPage): ?>
            <a href="<?= $paginator->get_url($paginator->currentPage + 1) ?>" aria-label="Próxima página"
                class="flex h-9 min-w-9 items-center justify-center rounded-full border border-zinc-800 px-3 font-display text-xs font-bold text-zinc-400 transition-colors hover:border-blue-500/50 hover:text-white">&raquo;</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
