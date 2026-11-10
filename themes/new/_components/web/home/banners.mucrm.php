<div class="mt-2 grid grid-cols-1 gap-2 lg:grid-cols-3">
    <?php foreach ([
        ['url' => to('donation'), 'title' => 'Doação', 'sub' => 'Ajude no desenvolvimento do servidor', 'art' => 0],
        ['url' => to('download'), 'title' => 'Começar', 'sub' => 'Comece a jogar em poucos cliques', 'art' => 1],
        ['url' => to('rankings'), 'title' => 'Estatísticas', 'sub' => 'Estatísticas detalhadas do servidor', 'art' => 4],
    ] as $banner): ?>
        <a href="<?= e($banner['url']) ?>" class="group relative block h-[120px] overflow-hidden rounded-sm border border-zinc-800/60 bg-zinc-950 bg-bronze-glow">
            <img src="<?= e(src('images/top_class/' . $banner['art'] . '.png')) ?>" alt="" class="pointer-events-none absolute -right-8 -top-3.5 h-[150px] w-auto max-w-none -scale-x-100 transition duration-500 group-hover:-scale-x-105 group-hover:scale-y-105 group-hover:brightness-110" loading="lazy" />
            <span class="pointer-events-none absolute inset-0 bg-gradient-to-r from-zinc-950/95 via-zinc-950/55 to-transparent"></span>
            <span class="absolute left-5 top-1/2 z-10 -translate-y-1/2">
                <span class="block font-serif text-2xl font-bold uppercase leading-none text-white transition-colors group-hover:text-brand-400"><?= e($banner['title']) ?></span>
                <span class="mt-1.5 block max-w-[170px] text-xs leading-tight text-zinc-300"><?= e($banner['sub']) ?></span>
            </span>
        </a>
    <?php endforeach; ?>
</div>
