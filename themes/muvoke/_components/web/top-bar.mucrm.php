<?php
$logged = (bool) ($logged ?? false);
?>
<div class="border-b border-zinc-800/70 bg-black/60" x-data="muvokeClock()">
    <div class="mx-auto flex h-9 max-w-[1400px] items-center justify-between gap-4 px-4 text-xs text-zinc-500 sm:px-6">
        <nav class="hidden items-center gap-5 sm:flex">
            <a href="<?= e(to('players.online')) ?>" class="hover:text-zinc-200">Jogadores online</a>
            <?php if ($postsUrl = muvoke_route('posts.all')): ?>
                <a href="<?= e($postsUrl) ?>" class="hover:text-zinc-200">Notícias</a>
            <?php endif; ?>
            <?php if (!$logged): ?>
                <a href="<?= e(to('recover.password')) ?>" class="hover:text-zinc-200">Recuperar senha</a>
            <?php endif; ?>
        </nav>

        <p class="ml-auto flex items-center gap-2">
            Hora do servidor
            <span class="font-display font-bold tabular-nums text-zinc-100" x-text="clock || '--:--'">--:--</span>
        </p>
    </div>
</div>
