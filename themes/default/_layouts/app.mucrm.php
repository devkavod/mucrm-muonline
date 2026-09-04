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
    <meta name="theme-color" content="#111827" />

    <link rel="stylesheet" href="<?= e(src('css/mucrm.css')) ?>" />
    <link rel="stylesheet" href="<?= e(theme_src('css/style.css')) ?>" />
    <script src="<?= e(src('js/dist/tailwind.js')) ?>?v=4"></script>
    <script>
        window.addEventListener('unhandledrejection', function (event) {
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

    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=Geist:100,200,300,400,500,600,700,800,900" rel="stylesheet" />
</head>

<body class="bg-[#1A1A1E] antialiased">

    <header
        class="relative flex justify-end px-8 items-center max-w-[1100px] mx-auto h-[300px] pointer-events-none"
        style="background-image: url('<?= e(theme_src("images/banner.jpg")) ?>'); background-size: 100% auto;">
        <img
            src="<?= e(src('images/logo.png')) ?>"
            title="<?= e(config('app.server.name', 'MUCRM Game Framework')) ?>"
            class="h-48 drop-shadow-[0_20px_50px_rgba(0,0,0,1)] pointer-events-auto" />
    </header>

    <main class="relative max-w-[1100px] mx-auto mb-20">
        <?= view('_components.web.navigation') ?>
        <div class="relative flex flex-col lg:flex-row justify-between items-start gap-1">
            <?= view('_components.web.sidebar-left') ?>
            <div class="flex-1 w-full space-y-6"><?= $content ?? '' ?></div>
            <?= view('_components.web.sidebar-right') ?>
        </div>
    </main>

    <footer class="bg-zinc-950/90 backdrop-blur-md border-t border-zinc-800 py-10">
        <div class="max-w-[1070px] mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-center md:text-left">
                <p class="text-zinc-100 font-bold tracking-tight text-lg uppercase">
                    <?= e(config('app.server.name', 'MUCRM Game Framework')) ?>
                </p>
                <p class="text-xs text-zinc-500 mt-1">
                    © Copyright <?= e(date('Y')) ?> | Todos os direitos reservados.
                </p>
            </div>

            <div class="flex flex-col items-center md:items-end">
                <span class="text-[10px] bg-zinc-800 px-2 py-1 rounded text-zinc-400 font-mono tracking-tighter">
                    ENGINE: MUCRM WEB 4.0
                </span>
                <p class="text-[10px] text-zinc-600 mt-2 uppercase tracking-widest italic-none">
                    Powered by MUCRM Game Framework
                </p>
            </div>
        </div>
    </footer>

    <?= stack_scripts() ?>
</body>

</html>