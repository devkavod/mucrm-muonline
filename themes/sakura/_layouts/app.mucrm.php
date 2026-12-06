<?php
$serverName = (string) config('app.server.name', 'MUCRM Game Framework');
$version    = (string) filemtime(__DIR__ . '/../assets/css/style.css');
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
    <meta name="theme-color" content="#0b0e0e" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Philosopher:wght@400;700&family=Roboto+Condensed:ital,wght@0,400;0,700;1,700;1,800&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet" />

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

<body class="sk-body min-h-screen overflow-x-hidden antialiased">

    <div class="relative isolate flex min-h-screen flex-col">


        <?= view('_components.web.navigation') ?>

        <!-- Hero: névoa clara, logo do servidor e a arte ao centro -->
        <header class="sk-hero" style="--sk-hero: url('<?= e(theme_src('images/banner.png')) ?>'); --sk-art: url('<?= e(theme_src('images/banner.jpg')) ?>');">

            <div class="sk-hero__scene" aria-hidden="true"></div>
            <div class="sk-hero__art" aria-hidden="true"></div>
            <div class="sk-hero__fog" aria-hidden="true"></div>

            <div class="sk-hero__inner">
                <a href="<?= e(to('home')) ?>" class="sk-hero__logo" aria-label="<?= e($serverName) ?>">
                    <img src="<?= e(theme_src('images/logo.png')) ?>" alt="<?= e($serverName) ?>" />
                </a>
            </div>

        </header>


        <!-- Duas colunas em todas as páginas: conteúdo e barra lateral -->
        <main class="sk-main sk-main--two">

            <div class="sk-content min-w-0">
                <?= $content ?? '' ?>
            </div>

            <aside class="web-sidebar sk-col sk-col--side min-w-0">
                <?= view('_components.web.sidebar-left') ?>
                <?= view('_components.web.sidebar-right') ?>
            </aside>

        </main>

        <footer class="sk-footer">

            <div class="sk-footer__inner">

                <a href="<?= e(to('home')) ?>" class="sk-footer__logo" aria-label="<?= e($serverName) ?>">
                    <img src="<?= e(theme_src('images/logo.png')) ?>" alt="<?= e($serverName) ?>" />
                </a>

                <nav class="sk-footer__nav" aria-label="Rodapé">
                    <a href="<?= e(to('home')) ?>">Início</a>
                    <a href="<?= e(to(logged() ? 'user.panel' : 'register')) ?>"><?= logged() ? 'Minha conta' : 'Cadastrar' ?></a>
                    <a href="<?= e(to('download')) ?>">Downloads</a>
                    <a href="<?= e(to('rankings')) ?>">Rankings</a>
                    <a href="<?= e(to('posts.all')) ?>">Notícias</a>
                    <a href="<?= e(to('info')) ?>">Informações</a>
                </nav>

            </div>

            <div class="sk-footer__bottom">
                <p>© <?= e(date('Y')) ?> <span><?= e($serverName) ?></span>. Todos os direitos reservados.</p>
                <p>Powered by MUCRM Game Framework</p>
            </div>

        </footer>

    </div>

    <?= stack_scripts() ?>

</body>

</html>
