<?php
/*
 * Barra lateral da conta (layouts/Account.vue): resumo da conta, grupos de menu e sair.
 */
require_once base_path('themes/muvoke/_helpers.php');

$account = $account ?? muvoke_account();

if (!$account) {
    return;
}

$options = $account['options'] ?? ['email' => true, 'password' => true, 'pid' => true];

$pathOf = static function (string $href): string {
    $path = parse_url($href, PHP_URL_PATH);
    $path = is_string($path) && $path !== '' ? '/' . trim($path, '/') : '/';

    return $path === '/' ? '/' : rtrim($path, '/');
};

$current = $pathOf((string) ($_SERVER['REQUEST_URI'] ?? '/'));

$conta = array_filter([
    ['label' => 'Painel da conta', 'route' => 'user.panel'],
    !empty($options['email']) ? ['label' => 'Alterar e-mail', 'route' => 'user.email'] : null,
    !empty($options['password']) ? ['label' => 'Alterar senha', 'route' => 'user.password'] : null,
    !empty($options['pid']) ? ['label' => 'Personal ID', 'route' => 'user.pid'] : null,
    ['label' => 'Suporte', 'route' => 'user.tickets.index'],
]);

$servicos = [];

foreach ($account['links'] as $link) {
    if ($link['route'] !== 'user.panel' && $link['route'] !== 'user.logout') {
        $servicos[] = ['label' => $link['label'], 'route' => $link['route']];
    }
}

$groups = [];

foreach ([['Conta', $conta], ['Serviços', $servicos]] as [$title, $items]) {
    $built = [];

    foreach ($items as $item) {
        $href = muvoke_route($item['route']);

        if ($href !== null) {
            $built[] = $item + ['href' => $href, 'path' => $pathOf($href)];
        }
    }

    if ($built) {
        $groups[] = ['title' => $title, 'items' => $built];
    }
}

/* Item ativo: o caminho mais longo que casa com a URL atual (ex.: /user/character/x → Painel). */
$activePath  = '';
$activeLabel = 'Menu da conta';

foreach ($groups as $group) {
    foreach ($group['items'] as $item) {
        $hit = $item['path'] !== '' && ($current === $item['path'] || str_starts_with($current . '/', $item['path'] . '/'));

        if ($hit && strlen($item['path']) > strlen($activePath)) {
            $activePath  = $item['path'];
            $activeLabel = $item['label'];
        }
    }
}

$initial = strtoupper(mb_substr(trim((string) ($account['name'] ?: '?')), 0, 1));
?>
<aside class="card overflow-hidden lg:sticky lg:top-[88px]" x-data="{ menuOpen: false }">
    <div class="relative overflow-hidden border-b border-zinc-800 p-5">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_0%_0%,rgba(255,120,28,0.18),transparent_60%)]"></div>
        <div class="relative flex items-center gap-3.5">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-b from-[#ffc24a] via-[#ff8a1c] to-[#e2481a] font-display text-xl font-black text-[#2a0c00]"><?= e($initial) ?></span>
            <div class="min-w-0">
                <p class="truncate font-display text-lg font-extrabold text-white"><?= e($account['name']) ?></p>
                <?php if ($account['plan']): ?>
                    <span class="chip-gold mt-1 uppercase"><?= e($account['plan']) ?></span>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($account['expires']): ?>
            <p class="relative mt-3 text-xs text-zinc-500">Plano expira em <span class="text-zinc-300"><?= e($account['expires']) ?></span></p>
        <?php endif; ?>

        <?php if ($account['coins']): ?>
            <dl class="relative mt-4 grid grid-cols-2 gap-2">
                <?php foreach ($account['coins'] as $coin): ?>
                    <div class="rounded-xl border border-zinc-800 bg-black/40 px-3 py-2">
                        <dt class="truncate text-[11px] text-zinc-500"><?= e($coin['name']) ?></dt>
                        <dd class="truncate font-display text-sm font-extrabold text-white"><?= e($coin['value']) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
    </div>

    <button type="button" class="flex w-full items-center justify-between px-5 py-3.5 text-sm font-semibold text-zinc-200 lg:hidden" :aria-expanded="menuOpen" @click="menuOpen = !menuOpen">
        <?= e($activeLabel) ?>
        <span class="inline-flex transition-transform" :class="menuOpen && 'rotate-180'"><i data-lucide="chevron-down" class="h-4 w-4"></i></span>
    </button>

    <nav class="space-y-4 p-3 max-lg:border-zinc-800" :class="menuOpen ? 'block max-lg:border-t' : 'hidden lg:block'">
        <?php foreach ($groups as $group): ?>
            <div>
                <p class="px-3 pb-1.5 font-display text-[10px] font-bold uppercase tracking-[0.14em] text-zinc-600"><?= e($group['title']) ?></p>
                <?php foreach ($group['items'] as $item): ?>
                    <a href="<?= e($item['href']) ?>" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold transition-colors <?= $item['path'] === $activePath ? 'bg-blue-950/70 text-blue-300 shadow-[inset_2px_0_0_var(--color-blue-400)]' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' ?>">
                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <a href="<?= e(to('user.logout')) ?>" class="flex items-center justify-between rounded-xl px-3 py-2.5 text-sm font-semibold text-zinc-500 transition-colors hover:bg-blood-950/60 hover:text-blood-300">
            Sair da conta
            <i data-lucide="log-out" class="h-[15px] w-[15px]"></i>
        </a>
    </nav>
</aside>
