<div class="relative h-44 overflow-hidden bg-zinc-950 sm:h-60">
    <?php if ($banner): ?>
        <img src="<?= e($banner) ?>" alt="" class="absolute inset-0 h-full w-full object-cover" />
    <?php else: ?>
        <div class="absolute inset-0 bg-hero bg-cover bg-center opacity-20"></div>
        <span class="absolute inset-x-0 top-[38%] text-center text-xs font-medium uppercase tracking-[0.2em] text-zinc-500">Sem imagem de perfil</span>
    <?php endif; ?>
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-zinc-950 via-transparent to-transparent"></div>

    <?php if (!empty($edit)): ?>
        <a href="<?= e($edit) ?>" class="absolute right-3 top-3 inline-flex h-9 items-center gap-2 rounded bg-surface/70 px-3 text-xs font-semibold text-zinc-200 transition-colors hover:bg-surface hover:text-brand-400">
            <i data-lucide="image-up" class="h-4 w-4"></i>
            <span>Alterar banner</span>
        </a>
    <?php endif; ?>
</div>
