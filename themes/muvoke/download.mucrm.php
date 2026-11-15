<?php
/* Download.vue */
require_once base_path('themes/muvoke/_helpers.php');

$server = muvoke_server();
$name   = $server['name'];
$logged = logged();
$banner = theme_src('images/banner.jpg');

/* O backend devolve todos os registros; só os ativos (com URL) aparecem no site. */
$list = array_values(array_filter(muvoke_rows($downloads ?? []), static function ($item): bool {
    $active = $item->active ?? true;

    return !empty($item->url) && $active !== false && $active !== 0 && $active !== '0';
}));

$main = $list[0] ?? null;

$size = static function (mixed $value): string {
    $mb = (float) $value;

    if (!$mb) {
        return '';
    }

    return $mb >= 1024 ? number_format($mb / 1024, 1, ',', '.') . ' GB' : number_format($mb, 0, ',', '.') . ' MB';
};

$requirements = [
    ['item' => 'Processador', 'minimum' => 'Intel Celeron 1.4 GHz', 'recommended' => 'Intel i3 2.0 GHz+'],
    ['item' => 'Memória', 'minimum' => '2 GB', 'recommended' => '4 GB+'],
    ['item' => 'Sistema', 'minimum' => 'Windows 7', 'recommended' => 'Windows 10 / 11'],
    ['item' => 'Vídeo', 'minimum' => '1 GB VRAM', 'recommended' => '4 GB+ VRAM'],
];

$drivers = [
    ['label' => 'NVIDIA', 'note' => 'GeForce', 'url' => 'https://www.nvidia.com/pt-br/drivers/'],
    ['label' => 'AMD', 'note' => 'Radeon', 'url' => 'https://www.amd.com/pt/support/download/drivers.html'],
    ['label' => 'Intel', 'note' => 'Gráficos integrados', 'url' => 'https://www.intel.com.br/content/www/br/pt/download-center/home.html'],
];

$steps = [
    $logged
        ? ['title' => 'Conta pronta', 'text' => 'Você já está conectado ao site.']
        : ['title' => 'Crie sua conta', 'text' => 'É grátis e leva menos de um minuto.', 'href' => (string) to('register'), 'action' => 'Criar conta'],
    ['title' => 'Baixe o cliente', 'text' => 'Escolha um dos links de download acima.'],
    ['title' => 'Instale ou extraia', 'text' => 'Rode o instalador ou extraia o arquivo numa pasta.'],
    ['title' => 'Entre no jogo', 'text' => 'Abra o launcher e use sua conta e senha.'],
];
?>
<section class="relative overflow-hidden rounded-2xl border border-zinc-800 bg-panel">
    <div class="absolute inset-0 bg-cover bg-center opacity-40" style="background-image: url('<?= e($banner) ?>')"></div>
    <div class="absolute inset-0 bg-[linear-gradient(90deg,rgba(11,9,7,0.96)_0%,rgba(11,9,7,0.8)_55%,rgba(11,9,7,0.4)_100%)]"></div>

    <div class="relative flex flex-col gap-8 p-8 sm:p-12 lg:flex-row lg:items-center lg:justify-between">
        <div class="max-w-xl">
            <p class="eyebrow">Download</p>
            <h1 class="display mt-3 text-4xl sm:text-5xl">Baixe e comece a <span class="text-gold">jogar</span></h1>
            <p class="mt-4 text-sm leading-relaxed text-zinc-300">
                Instale o cliente oficial de <?= e($name) ?><?php if ($server['version']): ?>&nbsp;<?= e($server['version']) ?><?php endif; ?>
                e entre no servidor em poucos minutos.
            </p>
        </div>

        <?php if ($main): ?>
            <div class="w-full rounded-2xl border border-white/10 bg-black/55 p-6 backdrop-blur-sm lg:w-[360px]">
                <p class="font-display text-[11px] font-extrabold uppercase tracking-[0.12em] text-zinc-400">Download principal</p>
                <p class="mt-1 truncate font-display text-xl font-extrabold text-white"><?= e($main->name) ?></p>
                <p class="mt-1 text-xs text-zinc-400">
                    <?php if (!empty($main->version)): ?>Versão <?= e($main->version) ?><?php endif; ?>
                    <?php if (!empty($main->version) && $size($main->size ?? 0) !== ''): ?> · <?php endif; ?>
                    <?= e($size($main->size ?? 0)) ?>
                </p>
                <a href="<?= e($main->url) ?>" target="_blank" rel="noreferrer" class="btn-primary btn-lg mt-5 w-full">Baixar agora</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<section>
    <?= view('_components.web.section-title', ['title' => 'Links de', 'gold' => 'download', 'subtitle' => 'Escolha o link de sua preferência. Se um estiver lento, tente outro.']) ?>

    <?php if ($list): ?>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <?php foreach ($list as $item): ?>
                <article class="card flex flex-col p-5 transition-colors hover:border-blue-500/40">
                    <div class="flex items-start gap-4">
                        <div class="min-w-0 flex-1">
                            <h3 class="truncate font-display text-base font-extrabold text-white"><?= e($item->name) ?></h3>
                            <div class="mt-1.5 flex flex-wrap gap-1.5">
                                <?php if (!empty($item->version)): ?>
                                    <span class="rounded-full bg-zinc-900 px-2.5 py-0.5 text-[11px] text-zinc-300">v<?= e(preg_replace('/^v/i', '', (string) $item->version)) ?></span>
                                <?php endif; ?>
                                <?php if ($size($item->size ?? 0) !== ''): ?>
                                    <span class="rounded-full bg-zinc-900 px-2.5 py-0.5 text-[11px] text-zinc-300"><?= e($size($item->size)) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($item->description)): ?>
                        <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-zinc-400"><?= e($item->description) ?></p>
                    <?php endif; ?>

                    <div class="mt-auto pt-5">
                        <a href="<?= e($item->url) ?>" target="_blank" rel="noreferrer" class="btn-ghost btn-sm w-full">Baixar</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="card flex flex-col items-center px-6 py-14 text-center">
            <p class="font-display text-lg font-extrabold uppercase text-white">Nenhum download disponível</p>
            <p class="mt-1 text-sm text-zinc-500">Os links do cliente aparecem aqui assim que forem publicados.</p>
        </div>
    <?php endif; ?>
</section>

<section>
    <?= view('_components.web.section-title', ['title' => 'Como', 'gold' => 'começar']) ?>

    <ol class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <?php foreach ($steps as $index => $step): ?>
            <li class="card relative flex flex-col p-5">
                <span class="font-display text-4xl font-black text-zinc-800"><?= e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                <p class="mt-3 font-display text-sm font-extrabold uppercase text-white"><?= e($step['title']) ?></p>
                <p class="mt-1 text-sm text-zinc-400"><?= e($step['text']) ?></p>
                <?php if (!empty($step['href'])): ?>
                    <a href="<?= e($step['href']) ?>" class="link-more mt-3"><?= e($step['action']) ?> ›</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

<section class="grid gap-5 lg:grid-cols-[1.6fr_1fr]">
    <div class="card overflow-hidden">
        <div class="card-head"><h2 class="card-title">Requisitos de sistema</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[480px] text-left text-sm">
                <thead>
                    <tr class="border-b border-zinc-800 font-display text-[11px] font-bold uppercase tracking-[0.08em] text-zinc-500">
                        <th class="px-5 py-3">Item</th>
                        <th class="px-5 py-3">Mínimo</th>
                        <th class="px-5 py-3 text-blue-400">Recomendado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/70">
                    <?php foreach ($requirements as $row): ?>
                        <tr>
                            <td class="px-5 py-3.5"><span class="font-semibold text-zinc-200"><?= e($row['item']) ?></span></td>
                            <td class="px-5 py-3.5 text-zinc-400"><?= e($row['minimum']) ?></td>
                            <td class="px-5 py-3.5 font-semibold text-white"><?= e($row['recommended']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="card-head"><h2 class="card-title">Drivers de vídeo</h2></div>
        <p class="px-5 pt-4 text-sm text-zinc-400">Driver de vídeo atualizado evita travamentos e telas pretas.</p>
        <ul class="space-y-2.5 p-5">
            <?php foreach ($drivers as $driver): ?>
                <li>
                    <a href="<?= e($driver['url']) ?>" target="_blank" rel="noreferrer"
                        class="group flex items-center justify-between gap-4 rounded-xl border border-zinc-800 bg-black/30 px-4 py-3 transition-colors hover:border-blue-500/40">
                        <span>
                            <span class="block font-display text-sm font-extrabold uppercase text-white"><?= e($driver['label']) ?></span>
                            <span class="block text-xs text-zinc-500"><?= e($driver['note']) ?></span>
                        </span>
                        <span class="flex items-center gap-1.5 text-xs font-semibold text-zinc-400 group-hover:text-blue-400">
                            Site oficial
                            <i data-lucide="external-link" class="h-3.5 w-3.5"></i>
                        </span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
