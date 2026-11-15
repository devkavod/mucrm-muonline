<?php
require_once base_path('themes/muvoke/_helpers.php');

$menu    = $menu ?? muvoke_menu();
$account = array_key_exists('account', get_defined_vars()) ? $account : muvoke_account();
$logo    = $logo ?? src('images/logo.png');
$name    = $name ?? (string) config('app.server.name', 'MUCRM');

$columns = [
    [
        'title' => 'Site',
        'links' => array_map(static fn($item) => ['label' => $item['label'], 'href' => $item['href']], array_slice($menu, 0, 6)),
    ],
    [
        'title' => 'Conta',
        'links' => $account
            ? array_map(static fn($item) => ['label' => $item['label'], 'href' => $item['href']], $account['links'])
            : [
                ['label' => 'Criar conta', 'href' => (string) to('register')],
                ['label' => 'Recuperar senha', 'href' => (string) to('recover.password')],
            ],
    ],
    [
        'title' => 'Informações',
        'links' => array_values(array_filter([
            ['label' => 'Sobre o servidor', 'href' => (string) to('info')],
            ['label' => 'Rankings', 'href' => (string) to('rankings')],
            ['label' => 'Jogadores online', 'href' => (string) to('players.online')],
            ($posts = muvoke_route('posts.all')) ? ['label' => 'Notícias', 'href' => $posts] : null,
        ])),
    ],
];

$support = $account
    ? ['href' => (string) to('user.tickets.index'), 'label' => 'Abrir suporte']
    : ['href' => (string) to('info'), 'label' => 'Ver informações'];
?>
<footer class="border-t border-zinc-800 bg-[#100e0b]">
    <div class="mx-auto grid max-w-[1400px] gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-[0.9fr_1fr_1fr_1fr_auto]">
        <div>
            <?php if ($logo): ?>
                <img src="<?= e($logo) ?>" alt="<?= e($name) ?>" class="h-16 w-auto" />
            <?php else: ?>
                <p class="display text-2xl"><?= e($name) ?></p>
            <?php endif; ?>
        </div>

        <?php foreach ($columns as $column): ?>
            <div>
                <p class="font-display text-sm font-extrabold uppercase text-white"><?= e($column['title']) ?></p>
                <ul class="mt-4 space-y-2 text-sm">
                    <?php foreach ($column['links'] as $link): ?>
                        <li><a href="<?= e($link['href']) ?>" class="text-zinc-400 transition-colors hover:text-blue-300"><?= e($link['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>

        <div class="space-y-5 sm:w-48">
            <div>
                <p class="font-display text-sm font-extrabold uppercase text-white">Download</p>
                <a href="<?= e(to('download')) ?>" class="btn-ghost btn-sm mt-3 w-full">Baixar o jogo</a>
            </div>
            <div>
                <p class="font-display text-sm font-extrabold uppercase text-white">Tem dúvidas?</p>
                <a href="<?= e($support['href']) ?>" class="btn-primary btn-sm mt-3 w-full"><?= e($support['label']) ?></a>
            </div>
        </div>
    </div>

    <div class="border-t border-zinc-800/80 py-5 text-center text-xs text-zinc-500">
        Copyright <?= e(date('Y')) ?> <?= e($name) ?>. Todos os direitos reservados.
        <span class="mx-2 text-zinc-700">·</span>
        <a href="https://mucrm.com.br" target="_blank" rel="noopener" class="hover:text-blue-400">Powered by MUCRM Web 5.0</a>
    </div>
</footer>
