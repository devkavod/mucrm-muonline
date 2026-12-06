<?php
$serverName = (string) config('app.server.name', 'MUCRM Game Framework');
$version    = (string) filemtime(__DIR__ . '/../assets/css/style.css');

// "Rei do PVP" do banner: o personagem com mais kills (PkCount).
try {
    $kingPvp = \DB::table('Character')->select('Name, Avatar')->desc('PkCount')->first();
} catch (\Throwable $e) {
    $kingPvp = null;
}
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
    <meta name="theme-color" content="#080808" />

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

<body class="tc-body">

    <div id="all" class="tc-all">

        <!-- Banner 980x300 com o box do Rei do PVP -->
        <div class="tc-banner" style="background-image: url('<?= e(theme_src('images/design/banner.jpg')) ?>');">

            <?php if ($kingPvp): ?>
                <div class="tc-king" style="background-image: url('<?= e(theme_src('images/design/transparent.png')) ?>');">
                    <strong><p>Rei do PVP</p></strong>
                    <a href="<?= e(to('profile.show', ['type' => 'char', 'name' => $kingPvp->Name])) ?>">
                        <img src="<?= e(avatar($kingPvp->Avatar)) ?>" width="85" height="90" alt="<?= e($kingPvp->Name) ?>" />
                        <p class="tc-king__name"><?= e($kingPvp->Name) ?></p>
                    </a>
                </div>
            <?php endif; ?>

        </div>

        <?= view('_components.web.navigation') ?>

        <div class="tc-content">

            <aside class="web-sidebar tc-aside">
                <?= view('_components.web.sidebar-left') ?>
            </aside>

            <div class="tc-section">
                <div id="conteudo" class="tc-conteudo">
                    <?= $content ?? '' ?>
                </div>
            </div>

        </div>

        <div class="tc-footer">
            <p>Copyright &copy; <?= e(date('Y')) ?> <?= e($serverName) ?> - Todos os Direitos Reservados</p>
            <p>MUCRM Game Framework</p>
            <p>Powered by: <a href="<?= e(to('home')) ?>">MUCRM</a> | Template: <a href="<?= e(to('home')) ?>">Technology</a></p>
        </div>

    </div>

    <?= stack_scripts() ?>

</body>

</html>
