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
    <meta name="theme-color" content="#1d1d1d" />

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

<body class="ds-body">

    <div id="wrap" class="ds-wrap">

        <div id="header" style="background-image: url('<?= e(theme_src('images/header.jpg')) ?>');"></div>

        <?= view('_components.web.navigation') ?>

        <div id="content" class="ds-content">

            <div id="sidebar" class="web-sidebar ds-sidebar">
                <?= view('_components.web.sidebar-left') ?>
            </div>

            <div id="conteudo" class="ds-conteudo">
                <?= $content ?? '' ?>
            </div>

            <div class="clear"></div>

            <div id="footer" class="ds-footer">
                <div class="left">
                    MUCRM Game Framework<br />
                    Powered by <strong><a href="<?= e(to('home')) ?>">MUCRM</a></strong><br />
                    &copy; <strong><?= e(date('Y')) ?></strong> - <strong><?= e($serverName) ?></strong> - Todos os direitos reservados.
                </div>
                <div class="right">
                    Melhor visualizado com <a href="https://www.mozilla.org/pt-BR/firefox/" target="_blank" rel="noopener">Mozilla Firefox</a><br />
                    Template: <strong><a href="<?= e(to('home')) ?>">DarkStyle</a></strong><br />
                </div>
            </div>

            <div class="clear"></div>

        </div>

    </div>

    <?= stack_scripts() ?>

</body>

</html>
