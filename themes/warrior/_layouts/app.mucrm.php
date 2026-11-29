<?php
$serverName = (string) config('app.server.name', 'MUCRM Game Framework');
$version    = (string) filemtime(__DIR__ . '/../assets/css/style.css');
$isHome     = to('home')->is_route();
?>
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0" />
    <meta name="robots" content="index, follow" />
    <meta name="description" content="<?= e(description()) ?>" />
    <link rel="canonical" href="<?= e(config('app.base_url')) ?>" />

    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?= e(config('app.base_url')) ?>" />
    <meta property="og:title" content="<?= e(title()) ?>" />
    <meta property="og:description" content="<?= e(description()) ?>" />
    <meta property="og:image" content="<?= e(image()) ?>" />
    <meta property="og:site_name" content="<?= e($serverName) ?>" />
    <meta property="og:locale" content="pt_BR" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="<?= e(config('app.base_url')) ?>" />
    <meta name="twitter:title" content="<?= e(title()) ?>" />
    <meta name="twitter:description" content="<?= e(description()) ?>" />
    <meta name="twitter:image" content="<?= e(image()) ?>" />

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <meta name="theme-color" content="#120a07" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,800;1,900&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>?v=<?= e($version) ?>" />

    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>

    <script>
        window.addEventListener('unhandledrejection', function(event) {
            var msg = event && event.reason ? String(event.reason.message || event.reason) : '';
            if (msg.indexOf("reading 'before'") !== -1) {
                event.preventDefault();
            }
        });
    </script>

    <script src="<?= e(src('js/dist/mucrm-core.min.js')) ?>" defer></script>
    <script src="<?= e(src('js/mucrm.js')) ?>"></script>
    <script src="<?= e(src('js/events.js')) ?>"></script>

    <?= stack_styles() ?>

    <title><?= e(title()) ?></title>
</head>

<body class="wr-body min-h-screen overflow-x-hidden antialiased">

    <div class="relative isolate flex min-h-screen flex-col">

        <?= view('_components.web.navigation') ?>

        <!-- Hero: castelo em chamas, guerreiro e brasas -->
        <header class="wr-hero<?= $isHome ? '' : ' wr-hero--compact' ?>" style="--wr-hero: url('<?= e(theme_src('images/banner.png')) ?>'); --wr-knight: url('<?= e(theme_src('images/banner.jpg')) ?>');">

            <div class="wr-hero__knight" aria-hidden="true"></div>
            <div class="wr-embers" aria-hidden="true">
                <?php for ($i = 0; $i < 18; $i++): ?><span></span><?php endfor; ?>
            </div>

            <div class="wr-hero__inner">

                <a href="<?= e(to('home')) ?>" class="wr-logo" aria-label="<?= e($serverName) ?>">
                    <span class="wr-logo__ring" aria-hidden="true"></span>
                    <span class="wr-logo__name"><?= e($serverName) ?></span>
                </a>

                <p class="wr-hero__tagline">
                    <?= e(config('app.server.version', '')) ?>
                    <?php if (config('app.server.experience')): ?>
                        · Experiência <?= e(config('app.server.experience')) ?>
                    <?php endif; ?>
                </p>

                <?php if ($isHome): ?>
                <div class="wr-hero__actions">

                    <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>" class="wr-btn wr-btn--gold">
                        <?= logged() ? 'Minha conta' : 'Criar conta grátis' ?>
                    </a>

                    <a href="<?= e(to('download')) ?>" class="wr-hero__link">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0-4-4m4 4 4-4M5 21h14" /></svg>
                        Baixar o jogo
                    </a>

                    <a href="<?= e(to('rankings')) ?>" class="wr-hero__link">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4ZM7 6H4a3 3 0 0 0 3 4M17 6h3a3 3 0 0 1-3 4" /></svg>
                        Rankings
                    </a>

                </div>
                <?php endif; ?>

            </div>

        </header>

        <!-- Área clara com corte diagonal sobre o hero -->
        <main class="wr-slab">

            <div class="wr-slab__inner">

                <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_300px]">

                    <div class="wr-content min-w-0 space-y-6">

                        <?= $content ?? '' ?>

                    </div>

                    <aside class="web-sidebar wr-sidebar min-w-0">

                        <?= view('_components.web.sidebar-right') ?>

                    </aside>

                </div>

            </div>

        </main>

        <footer class="wr-footer" style="--wr-hero: url('<?= e(theme_src('images/banner.png')) ?>');">

            <div class="wr-embers wr-embers--footer" aria-hidden="true">
                <?php for ($i = 0; $i < 10; $i++): ?><span></span><?php endfor; ?>
            </div>

            <div class="wr-footer__inner">

                <nav class="wr-footer__nav" aria-label="Rodapé">
                    <a href="<?= e(to('home')) ?>">Início</a>
                    <a href="<?= e(to('rankings')) ?>">Rankings</a>
                    <a href="<?= e(to('download')) ?>">Downloads</a>
                    <a href="<?= e(to('info')) ?>">Informações</a>
                    <a href="<?= e(to('posts.all')) ?>">Notícias</a>
                    <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>"><?= logged() ? 'Minha conta' : 'Cadastrar' ?></a>
                </nav>

                <a href="<?= e(to('home')) ?>" class="wr-footer__logo"><?= e($serverName) ?></a>

                <div class="wr-footer__bottom">
                    <p>© <?= e(date('Y')) ?> <?= e($serverName) ?>. Todos os direitos reservados.</p>
                    <p>Powered by MUCRM Game Framework</p>
                </div>

            </div>

        </footer>

    </div>

    <?= stack_scripts() ?>

</body>

</html>
