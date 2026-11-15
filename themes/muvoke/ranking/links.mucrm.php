<?php
/* Categorias do Rankings.vue (coluna da esquerda). Param opcional: active (slug do ranking aberto). */
if (!isset($active)) {
    /* O handler não envia o slug: ele é o último trecho de /ranking/{slug}. */
    $path   = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
    $active = preg_match('#/ranking/([^/]+)/?$#', $path, $match) ? urldecode($match[1]) : '';
}

$limit  = (int) config('rankings.geral_stats.limit', 5);
$boards = (array) config('rankings.geral_stats.rankings', []);
?>
<aside class="card overflow-hidden lg:sticky lg:top-24">
    <div class="card-head"><p class="card-title">Categorias</p></div>
    <nav class="flex gap-2 overflow-x-auto p-2 lg:flex-col lg:gap-1 lg:overflow-visible">
        <?php foreach ($boards as $item): ?>
            <?php
            if (empty($item['slug'])) {
                continue;
            }

            $on = $active === $item['slug'];
            ?>
            <a href="<?= e(to('rankings.show', ['slug' => $item['slug']])) ?>"
                class="group flex shrink-0 items-center gap-3 rounded-xl px-3 py-2.5 text-left transition-colors lg:w-full <?= $on ? 'bg-blue-950/60 text-blue-300 shadow-[inset_2px_0_0_var(--color-blue-400)]' : 'text-zinc-300 hover:bg-zinc-900 hover:text-white' ?>">
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-semibold"><?= e($item['title']) ?></span>
                    <span class="block text-[11px] text-zinc-500"><?= ($item['table'] ?? '') === 'Guild' ? 'Guilds' : 'Personagens' ?> · Top <?= e($limit) ?></span>
                </span>
            </a>
        <?php endforeach; ?>
    </nav>
</aside>
