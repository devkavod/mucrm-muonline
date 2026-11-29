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
    <meta property="og:site_name" content="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>" />
    <meta property="og:locale" content="pt_BR" />

    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:url" content="<?= e(config('app.base_url')) ?>" />
    <meta name="twitter:title" content="<?= e(title()) ?>" />
    <meta name="twitter:description" content="<?= e(description()) ?>" />
    <meta name="twitter:image" content="<?= e(image()) ?>" />

    <link rel="icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <link rel="shortcut icon" href="<?= e(src('images/favicon.ico')) ?>" type="image/x-icon" />
    <meta name="theme-color" content="#060b0d" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Barlow+Condensed:wght@500;600;700&family=Cinzel:wght@600;700;800&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>?v=<?= e((string) @filemtime(base_path('themes/' . config('system.theme') . '/assets/css/style.css'))) ?>" />

    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>

    <script>
        window.addEventListener('unhandledrejection', function(event) {
            var reason = event && event.reason;
            var msg = reason ? String(reason.message || reason) : '';
            if (msg.indexOf("reading 'before'") !== -1 || (reason && reason.isFromCancelledTransition)) {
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

<body class="ml-body min-h-screen overflow-x-hidden antialiased">

    <?php
    $onlineNow = array_sum(array_map('intval', get_accounts_online()));

    $fmt = static fn ($n): string => number_format((float) $n, 0, ',', '.');
    $isOnline = (int) config('app.server.status', 1) === 1;
    ?>

    <?= view('_components.web.navigation') ?>

    <section class="ml-hero" style="--ml-banner: url('<?= e(theme_src('images/banner.jpg')) ?>');">
        <div class="ml-hero__inner">
            <div class="ml-hero__brand">
                <img
                    class="ml-hero__logo"
                    src="<?= e(theme_src('images/logo.png')) ?>"
                    alt="<?= e(config('app.server.name', 'MUCRM')) ?>" />

                <div class="ml-hero__copy">
                    <span class="ml-hero__status <?= $isOnline ? '' : 'is-off' ?>">
                        Servidor <?= $isOnline ? 'online' : 'offline' ?> · <?= e($fmt($onlineNow)) ?> jogando agora
                    </span>

                    <h1 class="ml-hero__title">
                        A lenda de <?= e(config('app.server.name', 'MU')) ?> começa aqui
                    </h1>

                    <div class="ml-hero__cta">
                        <a href="<?= e(to('register')) ?>" class="ml-btn ml-btn--lg">Criar conta grátis</a>
                        <a href="<?= e(to('download')) ?>" class="ml-btn ml-btn--lg ml-btn--ghost">Baixar o jogo</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="ml-main">
        <div class="ml-grid">
            <aside class="ml-col ml-col--side web-sidebar">
                <?= view('_components.web.sidebar-left') ?>
            </aside>

            <div class="ml-col ml-col--content min-w-0">
                <?= $content ?? '' ?>
            </div>
        </div>
    </main>

    <footer class="ml-footer">
        <div class="ml-footer__inner">
            <div class="ml-footer__brand">
                <a href="<?= e(to('home')) ?>" class="ml-footer__logo">
                    <img src="<?= e(theme_src('images/logo.png')) ?>" alt="<?= e(config('app.server.name', 'MUCRM')) ?>" loading="lazy" />
                </a>
                <p>
                    <?= e(config('app.server.name', 'MU')) ?> <?= e(config('app.server.version')) ?>.
                    Entre na batalha, forme sua guild e escreva seu nome no Hall da Fama.
                </p>
                <a href="<?= e(to('register')) ?>" class="ml-btn ml-btn--sm">Criar conta grátis</a>
            </div>

            <nav class="ml-footer__col" aria-label="Navegação">
                <h3>Navegação</h3>
                <a href="<?= e(to('home')) ?>">Home</a>
                <a href="<?= e(to('register')) ?>">Cadastrar</a>
                <a href="<?= e(to('download')) ?>">Downloads</a>
                <a href="<?= e(to('info')) ?>">Informações</a>
            </nav>

            <nav class="ml-footer__col" aria-label="Comunidade">
                <h3>Comunidade</h3>
                <a href="<?= e(to('rankings')) ?>">Rankings</a>
                <a href="<?= e(to('plugins.forum')) ?>">Fórum</a>
                <a href="<?= e(to('players.online')) ?>">Jogadores online</a>
                <a href="<?= e(to('donation')) ?>">Doações VIP</a>
            </nav>

            <div class="ml-footer__col">
                <h3>Servidor</h3>
                <p class="ml-footer__status <?= $isOnline ? '' : 'is-off' ?>">
                    <?= $isOnline ? 'Online' : 'Offline' ?>
                    <span><?= e($fmt($onlineNow)) ?> jogando agora</span>
                </p>
                <a href="<?= e(to('download')) ?>" class="ml-btn ml-btn--ghost ml-btn--sm">Baixar o jogo</a>
            </div>
        </div>

        <div class="ml-footer__bar">
            <div class="ml-footer__bar-inner">
                <p>© <?= e(date('Y')) ?> <?= e(config('app.server.name', 'MUCRM')) ?> · Todos os direitos reservados.</p>

                <a href="https://mucrm.com.br" target="_blank" rel="noopener" class="ml-powered" title="Conheça o MUCRM Game Framework">
                    <small>Powered by</small>
                    <strong>MUCRM Game Framework</strong>
                    <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M6 3h7v7M13 3 4 12" /></svg>
                </a>
            </div>
        </div>
    </footer>

    <?= stack_scripts() ?>

</body>

</html>
